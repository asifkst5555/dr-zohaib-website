@props(['faqs'])
@if($faqs->isNotEmpty())
    <div class="faq">
        @foreach($faqs as $faq)
            <details @if($loop->first) open @endif>
                <summary>
                    <span class="faq-q">
                        <span>{{ $faq->question }}</span>
                        @if($faq->ur_question)<span class="faq-q-ur" lang="ur" dir="rtl">{{ $faq->ur_question }}</span>@endif
                    </span>
                    <span class="pm" aria-hidden="true">{{ \App\Support\Icon::svg('plus') }}</span>
                </summary>
                <p>{{ $faq->answer }}</p>
                @if($faq->ur_answer)<div class="faq-ur" lang="ur" dir="rtl">{{ $faq->ur_answer }}</div>@endif
            </details>
        @endforeach
    </div>
@endif
