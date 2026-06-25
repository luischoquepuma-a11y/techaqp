<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::connection()->getDriverName() !== 'pgsql') {
            return;
        }

        DB::unprepared(<<<'SQL'
            CREATE EXTENSION IF NOT EXISTS pg_trgm;

            CREATE INDEX IF NOT EXISTS products_name_trgm_idx
                ON products USING gin (name gin_trgm_ops);

            CREATE INDEX IF NOT EXISTS products_description_trgm_idx
                ON products USING gin (description gin_trgm_ops);

            CREATE INDEX IF NOT EXISTS products_category_id_idx
                ON products (category_id);

            CREATE UNIQUE INDEX IF NOT EXISTS products_single_featured_idx
                ON products ((is_featured))
                WHERE is_featured = true;

            CREATE OR REPLACE FUNCTION filter_products(
                p_search text DEFAULT NULL,
                p_category_id bigint DEFAULT NULL,
                p_order text DEFAULT NULL
            )
            RETURNS SETOF products
            LANGUAGE plpgsql
            STABLE
            AS $$
            BEGIN
                RETURN QUERY
                SELECT p.*
                FROM products p
                WHERE (
                        p_search IS NULL
                        OR btrim(p_search) = ''
                        OR p.name ILIKE '%' || p_search || '%'
                        OR coalesce(p.description, '') ILIKE '%' || p_search || '%'
                    )
                    AND (p_category_id IS NULL OR p.category_id = p_category_id)
                ORDER BY
                    CASE WHEN p_order = 'name_asc' THEN lower(p.name) END ASC,
                    CASE WHEN p_order = 'name_desc' THEN lower(p.name) END DESC,
                    CASE WHEN p_order = 'cost_asc' THEN p.cost END ASC,
                    CASE WHEN p_order = 'cost_desc' THEN p.cost END DESC,
                    CASE
                        WHEN coalesce(p_order, '') NOT IN ('name_asc', 'name_desc', 'cost_asc', 'cost_desc')
                        THEN p.created_at
                    END DESC,
                    p.id DESC;
            END;
            $$;

            CREATE OR REPLACE PROCEDURE set_featured_product(p_product_id bigint)
            LANGUAGE plpgsql
            AS $$
            BEGIN
                IF NOT EXISTS (SELECT 1 FROM products WHERE id = p_product_id) THEN
                    RAISE EXCEPTION 'Product % does not exist', p_product_id;
                END IF;

                UPDATE products
                SET is_featured = false, updated_at = CURRENT_TIMESTAMP
                WHERE is_featured = true AND id <> p_product_id;

                UPDATE products
                SET is_featured = true, updated_at = CURRENT_TIMESTAMP
                WHERE id = p_product_id;
            END;
            $$;

            CREATE OR REPLACE FUNCTION add_product_to_cart(
                p_user_id bigint,
                p_product_id bigint,
                p_quantity integer DEFAULT 1
            )
            RETURNS boolean
            LANGUAGE plpgsql
            VOLATILE
            AS $$
            DECLARE
                v_stock integer;
                v_current_quantity integer;
            BEGIN
                IF p_quantity < 1 THEN
                    RETURN false;
                END IF;

                SELECT stock
                INTO v_stock
                FROM products
                WHERE id = p_product_id
                FOR UPDATE;

                IF NOT FOUND THEN
                    RETURN false;
                END IF;

                SELECT quantity
                INTO v_current_quantity
                FROM cart_items
                WHERE user_id = p_user_id AND product_id = p_product_id
                FOR UPDATE;

                v_current_quantity := coalesce(v_current_quantity, 0);

                IF v_current_quantity + p_quantity > v_stock THEN
                    RETURN false;
                END IF;

                INSERT INTO cart_items (
                    user_id,
                    product_id,
                    quantity,
                    created_at,
                    updated_at
                )
                VALUES (
                    p_user_id,
                    p_product_id,
                    p_quantity,
                    CURRENT_TIMESTAMP,
                    CURRENT_TIMESTAMP
                )
                ON CONFLICT (user_id, product_id)
                DO UPDATE SET
                    quantity = cart_items.quantity + EXCLUDED.quantity,
                    updated_at = CURRENT_TIMESTAMP;

                RETURN true;
            END;
            $$;

            CREATE OR REPLACE FUNCTION complete_paid_order(
                p_order_id bigint,
                p_user_id bigint
            )
            RETURNS boolean
            LANGUAGE plpgsql
            VOLATILE
            AS $$
            DECLARE
                v_status varchar;
            BEGIN
                SELECT status
                INTO v_status
                FROM orders
                WHERE id = p_order_id AND user_id = p_user_id
                FOR UPDATE;

                IF NOT FOUND OR v_status <> 'pending' THEN
                    RETURN false;
                END IF;

                PERFORM p.id
                FROM products p
                JOIN order_items oi ON oi.product_id = p.id
                WHERE oi.order_id = p_order_id
                ORDER BY p.id
                FOR UPDATE OF p;

                IF EXISTS (
                    SELECT 1
                    FROM order_items oi
                    JOIN products p ON p.id = oi.product_id
                    WHERE oi.order_id = p_order_id
                      AND p.stock < oi.quantity
                ) THEN
                    RETURN false;
                END IF;

                UPDATE products p
                SET stock = p.stock - oi.quantity,
                    updated_at = CURRENT_TIMESTAMP
                FROM order_items oi
                WHERE oi.order_id = p_order_id
                  AND p.id = oi.product_id;

                UPDATE orders
                SET status = 'completed',
                    updated_at = CURRENT_TIMESTAMP
                WHERE id = p_order_id;

                DELETE FROM cart_items WHERE user_id = p_user_id;

                RETURN true;
            END;
            $$;
        SQL);
    }

    public function down(): void
    {
        if (DB::connection()->getDriverName() !== 'pgsql') {
            return;
        }

        DB::unprepared(<<<'SQL'
            DROP FUNCTION IF EXISTS complete_paid_order(bigint, bigint);
            DROP FUNCTION IF EXISTS add_product_to_cart(bigint, bigint, integer);
            DROP PROCEDURE IF EXISTS set_featured_product(bigint);
            DROP FUNCTION IF EXISTS filter_products(text, bigint, text);
            DROP INDEX IF EXISTS products_single_featured_idx;
            DROP INDEX IF EXISTS products_category_id_idx;
            DROP INDEX IF EXISTS products_description_trgm_idx;
            DROP INDEX IF EXISTS products_name_trgm_idx;
        SQL);
    }
};
