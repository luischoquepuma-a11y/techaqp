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
            CREATE OR REPLACE PROCEDURE create_product(
                p_name text,
                p_cost numeric,
                p_stock bigint,
                p_category_id bigint,
                p_image text DEFAULT NULL,
                p_description text DEFAULT NULL,
                p_is_featured boolean DEFAULT false
            )
            LANGUAGE plpgsql
            AS $$
            DECLARE
                v_product_id bigint;
            BEGIN
                IF p_name IS NULL OR btrim(p_name) = '' THEN
                    RAISE EXCEPTION USING
                        ERRCODE = '22023',
                        MESSAGE = 'PRODUCT_NAME_REQUIRED';
                END IF;

                IF char_length(btrim(p_name)) > 255 THEN
                    RAISE EXCEPTION USING
                        ERRCODE = '22001',
                        MESSAGE = 'PRODUCT_NAME_TOO_LONG';
                END IF;

                IF p_cost IS NULL OR p_cost < 0 THEN
                    RAISE EXCEPTION USING
                        ERRCODE = '23514',
                        MESSAGE = 'PRODUCT_COST_NEGATIVE';
                END IF;

                IF p_cost > 99999999.99 THEN
                    RAISE EXCEPTION USING
                        ERRCODE = '22003',
                        MESSAGE = 'PRODUCT_COST_OUT_OF_RANGE';
                END IF;

                IF p_stock IS NULL OR p_stock < 0 THEN
                    RAISE EXCEPTION USING
                        ERRCODE = '23514',
                        MESSAGE = 'PRODUCT_STOCK_NEGATIVE';
                END IF;

                IF p_stock > 2147483647 THEN
                    RAISE EXCEPTION USING
                        ERRCODE = '22003',
                        MESSAGE = 'PRODUCT_STOCK_OUT_OF_RANGE';
                END IF;

                IF p_category_id IS NULL
                    OR NOT EXISTS (SELECT 1 FROM categories WHERE id = p_category_id) THEN
                    RAISE EXCEPTION USING
                        ERRCODE = '23503',
                        MESSAGE = 'PRODUCT_CATEGORY_NOT_FOUND';
                END IF;

                IF p_image IS NOT NULL AND char_length(p_image) > 255 THEN
                    RAISE EXCEPTION USING
                        ERRCODE = '22001',
                        MESSAGE = 'PRODUCT_IMAGE_PATH_TOO_LONG';
                END IF;

                IF coalesce(p_is_featured, false) THEN
                    LOCK TABLE products IN SHARE ROW EXCLUSIVE MODE;

                    UPDATE products
                    SET is_featured = false,
                        updated_at = CURRENT_TIMESTAMP
                    WHERE is_featured = true;
                END IF;

                INSERT INTO products (
                    name,
                    cost,
                    stock,
                    category_id,
                    image,
                    description,
                    is_featured,
                    created_at,
                    updated_at
                )
                VALUES (
                    btrim(p_name),
                    p_cost,
                    p_stock::integer,
                    p_category_id,
                    nullif(btrim(p_image), ''),
                    nullif(btrim(p_description), ''),
                    coalesce(p_is_featured, false),
                    CURRENT_TIMESTAMP,
                    CURRENT_TIMESTAMP
                )
                RETURNING id INTO v_product_id;
            END;
            $$;

            CREATE OR REPLACE PROCEDURE update_product(
                p_product_id bigint,
                p_name text,
                p_cost numeric,
                p_stock bigint,
                p_category_id bigint,
                p_image text DEFAULT NULL,
                p_description text DEFAULT NULL,
                p_is_featured boolean DEFAULT false
            )
            LANGUAGE plpgsql
            AS $$
            BEGIN
                IF p_product_id IS NULL
                    OR NOT EXISTS (SELECT 1 FROM products WHERE id = p_product_id) THEN
                    RAISE EXCEPTION USING
                        ERRCODE = 'P0002',
                        MESSAGE = 'PRODUCT_NOT_FOUND';
                END IF;

                IF p_name IS NULL OR btrim(p_name) = '' THEN
                    RAISE EXCEPTION USING
                        ERRCODE = '22023',
                        MESSAGE = 'PRODUCT_NAME_REQUIRED';
                END IF;

                IF char_length(btrim(p_name)) > 255 THEN
                    RAISE EXCEPTION USING
                        ERRCODE = '22001',
                        MESSAGE = 'PRODUCT_NAME_TOO_LONG';
                END IF;

                IF p_cost IS NULL OR p_cost < 0 THEN
                    RAISE EXCEPTION USING
                        ERRCODE = '23514',
                        MESSAGE = 'PRODUCT_COST_NEGATIVE';
                END IF;

                IF p_cost > 99999999.99 THEN
                    RAISE EXCEPTION USING
                        ERRCODE = '22003',
                        MESSAGE = 'PRODUCT_COST_OUT_OF_RANGE';
                END IF;

                IF p_stock IS NULL OR p_stock < 0 THEN
                    RAISE EXCEPTION USING
                        ERRCODE = '23514',
                        MESSAGE = 'PRODUCT_STOCK_NEGATIVE';
                END IF;

                IF p_stock > 2147483647 THEN
                    RAISE EXCEPTION USING
                        ERRCODE = '22003',
                        MESSAGE = 'PRODUCT_STOCK_OUT_OF_RANGE';
                END IF;

                IF p_category_id IS NULL
                    OR NOT EXISTS (SELECT 1 FROM categories WHERE id = p_category_id) THEN
                    RAISE EXCEPTION USING
                        ERRCODE = '23503',
                        MESSAGE = 'PRODUCT_CATEGORY_NOT_FOUND';
                END IF;

                IF p_image IS NOT NULL AND char_length(p_image) > 255 THEN
                    RAISE EXCEPTION USING
                        ERRCODE = '22001',
                        MESSAGE = 'PRODUCT_IMAGE_PATH_TOO_LONG';
                END IF;

                IF coalesce(p_is_featured, false) THEN
                    LOCK TABLE products IN SHARE ROW EXCLUSIVE MODE;

                    UPDATE products
                    SET is_featured = false,
                        updated_at = CURRENT_TIMESTAMP
                    WHERE is_featured = true AND id <> p_product_id;
                END IF;

                UPDATE products
                SET name = btrim(p_name),
                    cost = p_cost,
                    stock = p_stock::integer,
                    category_id = p_category_id,
                    image = nullif(btrim(p_image), ''),
                    description = nullif(btrim(p_description), ''),
                    is_featured = coalesce(p_is_featured, false),
                    updated_at = CURRENT_TIMESTAMP
                WHERE id = p_product_id;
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
            DROP PROCEDURE IF EXISTS update_product(bigint, text, numeric, bigint, bigint, text, text, boolean);
            DROP PROCEDURE IF EXISTS create_product(text, numeric, bigint, bigint, text, text, boolean);
        SQL);
    }
};
