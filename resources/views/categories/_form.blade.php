@php($editing = isset($category))

<div class="space-y-5">
    <div>
        <label for="name" class="aqp-label">Nombre de la categoría</label>
        <input id="name"
               type="text"
               name="name"
               value="{{ old('name', $editing ? $category->name : '') }}"
               class="aqp-field"
               placeholder="Ej. Laptops"
               required>
        <p class="aqp-help">El slug se generará automáticamente a partir del nombre.</p>
        @error('name') <p class="aqp-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="description" class="aqp-label">Descripción</label>
        <textarea id="description"
                  name="description"
                  rows="5"
                  class="aqp-textarea"
                  placeholder="Explica qué productos pertenecen a esta categoría...">{{ old('description', $editing ? $category->description : '') }}</textarea>
        @error('description') <p class="aqp-error">{{ $message }}</p> @enderror
    </div>
</div>
