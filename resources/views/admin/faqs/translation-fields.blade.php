@php($t = $faq->translations->firstWhere('locale', $locale))
<x-input :name="'translations['.$locale.'][question]'" :label="__('Question')" :value="$t?->question" maxlength="255" />
<x-input :name="'translations['.$locale.'][answer]'" as="textarea" rows="5" :label="__('Answer')" :value="$t?->answer" />
