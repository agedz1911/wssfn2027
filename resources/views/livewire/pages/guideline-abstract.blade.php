<div>
    <section class=" relative pb-0">
        <div class="absolute inset-0 bg-gradient-to-t from-[#018284] to-[#79d4d6]"></div>
        <div class="py-16 lg:py-28 text-center relative">
            <h2 class="text-white uppercase text-2xl font-bold tracking-wide lg:text-4xl">Abstract submission</h2>
        </div>
    </section>

    <section class="py-12 max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 ">
        @foreach ($guidelineAbstracts as $abstract)
        <div class="card bg-white border border-[#79d4d6]/25 shadow-xs rounded-xl mb-5">
            <div class="card-body p-5 space-y-3">
                <h4 class="card-title text-lg font-bold text-[#018284] border-l-4 border-[#79d4d6] pl-3">{{
                    $abstract->title }}</h4>
                {!! str($abstract->description)->markdown()->sanitizeHtml() !!}
            </div>
        </div>
        @endforeach
    </section>
</div>