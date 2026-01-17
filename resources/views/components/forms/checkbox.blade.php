@props(["name"])

<input {{ $attributes->merge(["class" => "w-4 h-4 border border-default-medium rounded-xs bg-neutral-secondary-medium focus:ring-2 focus:ring-brand-soft", "type" => "checkbox", "id" => $name, "name" => $name ]) }} />