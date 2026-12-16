@props(['kind', 'fluid' => false])

{{-- The graphics of the About headline and the call to action, sized in em so they follow the headline: a close-up of the baths, the rectifier, and parts on the rail. --}}
<x-landing.lab-scene :name="['bar' => 'bath', 'chart' => 'power', 'hexagons' => 'parts'][$kind]" data-about-art
    :still="$kind === 'bar' ? 270 : 0"
    {{ $attributes->class(['aspect-[481/92] rounded-[0.2em]', 'block w-full' => $fluid, 'hidden h-[0.705em] w-[3.69em] shrink-0 md:block' => ! $fluid]) }} />
