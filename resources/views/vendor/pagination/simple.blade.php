@if($paginator->hasPages())
    <nav style="display:flex;align-items:center;justify-content:space-between;gap:12px;">
        <div style="font-size:12px;color:var(--gray);">
            Showing {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ $paginator->total() }}
        </div>
        <div style="display:flex;gap:4px;">
            {{-- Previous --}}
            @if($paginator->onFirstPage())
                <span
                    style="padding:6px 12px;border:1px solid var(--border);border-radius:6px;font-size:12px;color:#cbd5e1;cursor:default;">
                    <i class="fas fa-chevron-left"></i>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}"
                    style="padding:6px 12px;border:1px solid var(--border);border-radius:6px;font-size:12px;color:var(--dark);text-decoration:none;transition:all 0.2s;"
                    onmouseover="this.style.background='var(--primary)';this.style.color='white';this.style.borderColor='var(--primary)'"
                    onmouseout="this.style.background='';this.style.color='var(--dark)';this.style.borderColor='var(--border)'">
                    <i class="fas fa-chevron-left"></i>
                </a>
            @endif

            {{-- Page Numbers --}}
            @foreach($elements as $element)
                @if(is_string($element))
                    <span style="padding:6px 10px;font-size:12px;color:var(--gray);">{{ $element }}</span>
                @endif

                @if(is_array($element))
                    @foreach($element as $page => $url)
                        @if($page == $paginator->currentPage())
                            <span
                                style="padding:6px 12px;background:var(--primary);color:white;border-radius:6px;font-size:12px;font-weight:600;">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}"
                                style="padding:6px 12px;border:1px solid var(--border);border-radius:6px;font-size:12px;color:var(--dark);text-decoration:none;transition:all 0.2s;"
                                onmouseover="this.style.background='var(--primary-light)'"
                                onmouseout="this.style.background=''">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next --}}
            @if($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}"
                    style="padding:6px 12px;border:1px solid var(--border);border-radius:6px;font-size:12px;color:var(--dark);text-decoration:none;transition:all 0.2s;"
                    onmouseover="this.style.background='var(--primary)';this.style.color='white';this.style.borderColor='var(--primary)'"
                    onmouseout="this.style.background='';this.style.color='var(--dark)';this.style.borderColor='var(--border)'">
                    <i class="fas fa-chevron-right"></i>
                </a>
            @else
                <span
                    style="padding:6px 12px;border:1px solid var(--border);border-radius:6px;font-size:12px;color:#cbd5e1;cursor:default;">
                    <i class="fas fa-chevron-right"></i>
                </span>
            @endif
        </div>
    </nav>
@endif
