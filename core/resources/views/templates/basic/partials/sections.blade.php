@if ($sections->secs != null)
    @php
        $exclude = ['call_action', 'subscribe', 'feature'];
        $lastHadBg = false;
        $first = true;
        $staticPages = ['contact', 'blog', 'plans'];

        if (in_array(request()->route()->getName(), $staticPages)) {
            $first = false;
        }
    @endphp

    @foreach (json_decode($sections->secs) as $sec)
        @php
            $content = getContent($sec . '.content', true);

            if ($first) {
                $className = '';
                $first = false;
            } else {
                $className = $lastHadBg ? '' : 'section-bg';
            }
        @endphp

        @if (!in_array($sec, $exclude))
            @include('Template::sections.' . $sec)
        @else
            @include('Template::sections.' . $sec)
        @endif

        @php
            $lastHadBg = $className === 'section-bg';
        @endphp
    @endforeach
@endif
