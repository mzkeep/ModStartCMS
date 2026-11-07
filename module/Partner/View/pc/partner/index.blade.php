@extends($_viewFrame)

@section('pageTitleMain'){{modstart_config('Partner_Title','友情链接')}}@endsection
@section('pageKeywords'){{modstart_config('Partner_Title','友情链接')}}@endsection
@section('pageDescription'){{modstart_config('Partner_Title','友情链接')}}@endsection

{!! \ModStart\ModStart::js('asset/common/lazyLoad.js') !!}

@section('bodyContent')

    <div class="tw-mb-2">
        <div class="tw-px-10 tw-py-12" style="background-color:var(--color-primary-light-bg);background-image:radial-gradient(70%% 130%% at 10%% 0,var(--color-primary-soft) 0,transparent 58%%),radial-gradient(60%% 120%% at 100%% 100%%,var(--color-primary-glow) 0,transparent 62%%)">
            <div class="tw-mx-auto" style="max-width:var(--container-width)">
                <h1 class="tw-text-4xl tw-font-bold tw-text-gray-900" style="font-family:var(--font-family-serif)">
                    <i class="iconfont icon-users"></i>
                    友情链接
                </h1>
            </div>
        </div>
    </div>

    <div class="ub-container margin-bottom">
        @if(empty($records))
            <div class="ub-empty">
                <div class="icon">
                    <i class="iconfont icon-empty-box"></i>
                </div>
                <div class="text">暂无记录</div>
            </div>
        @else
            <div class="ub-content-box" style="padding-top:1.875rem;">
                <div class="ub-list-items">
                    <div class="row">
                        @foreach($records as $r)
                            <div class="col-md-2 col-4">
                                <div class="item-n">
                                    @if(!empty($linkDisable))
                                        @if(!empty($r['logo']))
                                            <div class="image">
                                                <div class="cover contain ub-cover-3-1" data-src="{{$r['logo']}}"></div>
                                            </div>
                                        @else
                                            <div class="text">
                                                <div class="cover ub-cover-3-1">
                                                    <span class="content">{{$r['title']}}</span>
                                                </div>
                                            </div>
                                        @endif
                                    @else
                                        @if(!empty($r['logo']))
                                            <a class="image" href="{{$r['link']}}" target="_blank">
                                                <div class="cover contain ub-cover-3-1" data-src="{{$r['logo']}}"></div>
                                            </a>
                                        @else
                                            <a class="text" href="{{$r['link']}}" target="_blank">
                                                <div class="cover ub-cover-3-1">
                                                    <span class="content">{{$r['title']}}</span>
                                                </div>
                                            </a>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>

@endsection
