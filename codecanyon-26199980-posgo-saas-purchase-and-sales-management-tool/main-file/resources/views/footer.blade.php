<footer class="dash-footer">
    <div class="footer-wrapper">
        <div class="py-1">
            <span class="text-muted">
                @if (empty(\App\Models\Utility::getValByName('footer_text')))
                    &copy; {{ date('Y') }} 
                @endif
                {{ \App\Models\Utility::getValByName('footer_text') ? \App\Models\Utility::getValByName('footer_text') : config('app.name', 'POSGo Saas') }}
            </span>
        </div>
        
        <ul class="nav justify-content-center justify-content-md-end">
            @if(env('FOOTER_LINK_1') && env('FOOTER_VALUE_1'))
                <li class="nav-item">
                    <a class="nav-link" href="{{ env('FOOTER_VALUE_1') }}"><span class="text-muted">{{ env('FOOTER_LINK_1') }}</span></a>
                </li>
            @endif
            @if(env('FOOTER_LINK_2') && env('FOOTER_VALUE_2'))
                <li class="nav-item">
                    <a class="nav-link" href="{{ env('FOOTER_VALUE_2') }}"><span class="text-muted">{{ env('FOOTER_LINK_2') }}</span></a>
                </li>
            @endif
            @if(env('FOOTER_LINK_3') && env('FOOTER_VALUE_3'))
                <li class="nav-item">
                    <a class="nav-link" href="{{ env('FOOTER_VALUE_3') }}"><span class="text-muted">{{ env('FOOTER_LINK_3') }}</span></a>
                </li>
            @endif
        </ul>
    </div>
</footer>
