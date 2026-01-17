<select {{ $attributes->merge(["class" => "block w-full px-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body text-black"]) }}>
    <option selected>Choose a Option</option>
    {{ $slot }}
</select>