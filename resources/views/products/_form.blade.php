@php($editing = isset($product))

<div class="aqp-form-grid">
    <div class="aqp-form-full">
        <label for="name" class="aqp-label">Nombre del producto</label>
        <input id="name"
               type="text"
               name="name"
               value="{{ old('name', $editing ? $product->name : '') }}"
               class="aqp-field"
               placeholder="Ej. Laptop HP Pavilion 15"
               required>
        @error('name') <p class="aqp-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="cost" class="aqp-label">Costo (USD)</label>
        <input id="cost"
               type="number"
               step="0.01"
               min="0"
               name="cost"
               value="{{ old('cost', $editing ? $product->cost : '') }}"
               class="aqp-field"
               placeholder="0.00"
               required>
        @error('cost') <p class="aqp-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="stock" class="aqp-label">Stock disponible</label>
        <input id="stock"
               type="number"
               min="0"
               name="stock"
               value="{{ old('stock', $editing ? $product->stock : '') }}"
               class="aqp-field"
               placeholder="0"
               required>
        @error('stock') <p class="aqp-error">{{ $message }}</p> @enderror
    </div>

    <div class="aqp-form-full">
        <label for="category_id" class="aqp-label">Categoría</label>
        <select id="category_id" name="category_id" class="aqp-select" required>
            <option value="">Selecciona una categoría</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    @selected((string) old('category_id', $editing ? $product->category_id : '') === (string) $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id') <p class="aqp-error">{{ $message }}</p> @enderror
    </div>

    <div class="aqp-form-full">
        <label for="description" class="aqp-label">Descripción</label>
        <textarea id="description"
                  name="description"
                  rows="4"
                  class="aqp-textarea"
                  placeholder="Describe las características principales del producto...">{{ old('description', $editing ? $product->description : '') }}</textarea>
        @error('description') <p class="aqp-error">{{ $message }}</p> @enderror
    </div>

    <div class="aqp-form-full">
        <label for="image" class="aqp-label">{{ $editing ? 'Reemplazar imagen' : 'Imagen del producto' }}</label>

        @if($editing && $product->image)
            <div class="mb-3 flex items-center gap-3 p-3 border border-slate-200 rounded-xl bg-slate-50">
                <img src="{{ asset('storage/' . $product->image) }}"
                     alt="Imagen actual de {{ $product->name }}"
                     class="w-20 h-20 object-cover rounded-xl border border-slate-200">
                <div>
                    <div class="text-xs font-extrabold text-slate-700">Imagen actual</div>
                    <p class="aqp-help">Si no seleccionas otro archivo, esta imagen se conservará.</p>
                </div>
            </div>
        @endif

        <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp" class="aqp-file">
        <p class="aqp-help">Formatos: JPEG, PNG, JPG, GIF o WEBP. Tamaño máximo: 2 MB.</p>
        @error('image') <p class="aqp-error">{{ $message }}</p> @enderror
    </div>

    <div class="aqp-form-full">
        <input type="hidden" name="is_featured" value="0">
        <label class="flex items-start gap-3 rounded-xl border border-blue-100 bg-blue-50/70 p-4">
            <input type="checkbox"
                   name="is_featured"
                   value="1"
                   class="mt-0.5 rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                   @checked((bool) old('is_featured', $editing ? $product->is_featured : false))>
            <span>
                <span class="block text-sm font-extrabold text-slate-800">Mostrar en la portada de la tienda</span>
                <span class="mt-1 block text-xs leading-relaxed text-slate-500">
                    Este producto reemplazará al destacado actual en el recuadro principal. Solo puede haber uno destacado.
                </span>
            </span>
        </label>
        @error('is_featured') <p class="aqp-error">{{ $message }}</p> @enderror
    </div>
</div>
