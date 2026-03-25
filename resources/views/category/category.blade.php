@extends('layouts.app')
@section('content')
<div class="px-4 sm:px-6 md:px-10 lg:px-20 py-20 lg:py-28 bg-[#F8F8F8]">
    <h3 class="text-black text-xl sm:text-base lg:text-2xl font-semibold leading-normal mb-4 lg:mb-6">All Categories</h3>
    
    <!-- Desktop/Tablet Grid View (Hidden on small screens) -->
    <div class="hidden sm:grid sm:grid-cols-1 md:grid-cols-2 2xl:grid-cols-2 gap-4 lg:gap-5">
        @forelse($categoryData as $category)
            <div>
                <div class="w-full overflow-hidden h-full min-h-[300px] md:min-h-[432px] bg-gray-200 p-4 sm:p-6 lg:p-8 relative rounded-md flex-col justify-between items-start gap-12 lg:gap-24 inline-flex mb-4 lg:mb-8">
                    <!-- Category Image -->
                    <div class="w-full h-full absolute bottom-0 right-0 pointer-events-none">
                        <img 
                            alt="{{ $category->category }}" 
                            loading="lazy" 
                            decoding="async" 
                            data-nimg="fill" 
                            class="object-cover object-right-top"
                            sizes="(max-width: 768px) 100vw, (max-width: 1200px) 100vw, 100vw"
                            src="{{ $category->category_image ? asset('images/category/' . $category->category_image) : asset('images/category/placeholder.jpg') }}"
                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;"
                        >
                    </div>
                    <!-- Category Link -->
                    <a class="self-stretch z-10 text-white text-3xl sm:text-4xl md:text-5xl lg:text-6xl 2xl:text-8xl font-black capitalize flex items-center"
                        href="{{ route('category.show', $category->category_slug) }}">
                        {{ $category->category }}
                        <span class="ml-2">
                            <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
                                <path fill="none" d="M0 0h24v24H0z"></path>
                                <path d="M6 6v2h8.59L5 17.59 6.41 19 16 9.41V18h2V6z"></path>
                            </svg>
                        </span>
                    </a>
                    <!-- Subcategories -->
                    <div class="justify-start items-start gap-2 flex flex-wrap max-w-full sm:max-w-[80%] md:max-w-[74%] z-10">
                        @forelse($category->subcategories as $subcategory)
                            <a class="px-2 py-1 sm:px-3 sm:py-2 bg-white/70 rounded-3xl text-stone-950 text-xs sm:text-sm mb-1"
                               href="{{ route('subcategory.specific', [$category->category_slug, $subcategory->subcategory_slug]) }}">
                                {{ $subcategory->subCategory ?? 'Unnamed Subcategory' }}
                            </a>
                        @empty
                            <span class="text-white/70 text-xs sm:text-sm">No subcategories available</span>
                        @endforelse
                    </div>
                </div>
            </div>
        @empty
            <p class="text-gray-600">No categories available.</p>
        @endforelse
    </div>

    <!-- New Grid-Style Mobile View (Similar to the provided image) -->
    <div class="sm:hidden">
        <div class="grid grid-cols-2 gap-2">
            @forelse($categoryData as $category)
                <a href="{{ route('category.show', $category->category_slug) }}" class="block relative bg-white rounded-lg overflow-hidden shadow-sm">
                    <!-- Category Image -->
                    <div class="aspect-square relative overflow-hidden">
                        <img 
                            alt="{{ $category->category }}" 
                            src="{{ $category->category_image ? asset('images/category/' . $category->category_image) : asset('images/category/placeholder.jpg') }}"
                            class="object-cover w-full h-full"
                            loading="lazy"
                        >
                    </div>
                    <!-- Category Name -->
                    <div class="p-2 bg-white">
                        <h4 class="font-medium text-black text-sm">{{ $category->category }}</h4>
                    </div>
                </a>
            @empty
                <p class="text-gray-600 col-span-2">No categories available.</p>
            @endforelse
        </div>
        <!-- Subcategories Section (Accessible through main category) -->
        <div class="mt-8">
            <h4 class="text-sm font-semibold mb-3">Popular Subcategories</h4>
            <div class="flex flex-wrap gap-2">
                @php $count = 0; @endphp
                @foreach($categoryData as $category)
                    @foreach($category->subcategories as $subcategory)
                        @if($count < 8)
                            <a href="{{ route('subcategory.specific', [$category->category_slug, $subcategory->subcategory_slug]) }}"
                               class="px-3 py-1.5 bg-white text-gray-800 rounded-full text-xs shadow-sm">
                                {{ $subcategory->subCategory ?? 'Unnamed Subcategory' }}
                            </a>
                            @php $count++; @endphp
                        @endif
                    @endforeach
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection