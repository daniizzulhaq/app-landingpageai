@php($t = $category->translations->firstWhere('locale', $locale))
<x-input :name="'translations['.$locale.'][name]'" :label="__('Name')" :value="$t?->name" maxlength="80" />
<x-input :name="'translations['.$locale.'][description]'" :label="__('Short description')" :value="$t?->description" maxlength="255" />
