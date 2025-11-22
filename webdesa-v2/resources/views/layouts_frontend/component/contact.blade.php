<div class="col-xs-12 col-sm-4 custom_left">
    <div class="sidebar">
        <div class="list_block sidebar_item">
            <h3>Contacts</h3>
            <ul class="contact_info">
                @php
                    $rawLines = explode("\n", $info->first()?->module->content ?? '');
                @endphp
                @forelse ($rawLines as $line)
                    @php
                        $line = trim($line);
                        if (filter_var($line, FILTER_VALIDATE_EMAIL)) {
                            $icon = 'envelope';
                            $html = '<a href="mailto:' . $line . '">' . $line . '</a>';
                        } elseif (filter_var($line, FILTER_VALIDATE_URL)) {
                            $icon = 'globe';
                            $html = '<a href="' . $line . '">' . $line . '</a>';
                        } elseif (preg_match('/^[0-9\-\+\s]+$/', $line)) {
                            $icon = 'phone';
                            $html = $line;
                        } else {
                            $icon = 'home';
                            $html = $line;
                        }
                    @endphp
                    <li><i class="fa fa-{{ $icon }}"></i> {!! $html !!}</li>
                @empty
                    <li>Tidak ada informasi kontak.</li>
                @endforelse
            </ul>
        </div>
        @include('layouts_frontend.component.work_hour')
    </div><!--end sidebar-->
</div>
