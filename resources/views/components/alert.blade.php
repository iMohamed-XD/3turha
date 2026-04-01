@props(['type','message','timeout'=>5000])

@if (session()->has($type))
<div
    x-data="{
        show: true,
        progress: 100,
        start() {
            let duration = {{ $timeout }};
            let interval = 20;
            let step = 100 / (duration / interval);

            let timer = setInterval(() => {
                this.progress -= step;

                if (this.progress <= 0) {
                    this.show = false;
                    clearInterval(timer);
                }
            }, interval);
        }
    }"
    x-init="start()"
    x-show="show"
    x-transition

    class="fixed top-4 left-1/2 -translate-x-1/2 z-50
        w-full max-w-md shadow-lg rounded overflow-hidden
        text-white
        {{ $type == 'success' ? 'bg-green-500' : 'bg-red-500' }}"
>

    <!-- Content -->
    <div class="flex items-start justify-between p-4">

        <div class="pr-4">
            {{ $message }}
        </div>

        <!--  Close Button -->
        <button
            @click="show = false"
            class="ml-2 text-white hover:text-gray-200 text-xl leading-none"
        >
            &times;
        </button>
    </div>

    <!--  Progress Bar -->
    <div class="h-1 bg-black/20">
        <div
            class="h-full bg-white/80 transition-all"
            :style="`width: ${progress}%`"
        ></div>
    </div>

</div>
@endif
