@extends($_viewFrame)

@section('pageTitleMain'){{$cat['seoTitle']?$cat['seoTitle']:$cat['title']}}@endsection
@section('pageKeywords'){{$cat['seoKeywords']?$cat['seoKeywords']:$cat['title']}}@endsection
@section('pageDescription'){{$cat['seoDescription']?$cat['seoDescription']:$cat['title']}}@endsection

@section('bodyContent')

    <div class="tw-mb-2">
        <div class="tw-px-10 tw-py-12" style="background-color:var(--color-primary-light-bg);background-image:radial-gradient(70%% 130%% at 10%% 0,var(--color-primary-soft) 0,transparent 58%%),radial-gradient(60%% 120%% at 100%% 100%%,var(--color-primary-glow) 0,transparent 62%%)">
            <div class="tw-mx-auto" style="max-width:var(--container-width)">
                <h1 class="animated fadeInUp tw-text-4xl tw-font-bold tw-text-gray-900" style="font-family:var(--font-family-serif)">
                    {{$cat['title']}}
                </h1>
                <div class="animated fadeInUp tw-mt-4 tw-text-base tw-text-gray-600 tw-leading-relaxed">
                    {{$cat['subTitle']}}
                </div>
            </div>
        </div>
    </div>

    <div class="ub-container">
        <div class="ub-breadcrumb">
            <a href="{{modstart_web_url('')}}">首页</a>
            @foreach($catChain as $i=>$c)
                <a class="@if(count($catChain)==$i+1) active @endif"
                   href="{{modstart_web_url($c['url'])}}">{{$c['title']}}</a>
            @endforeach
        </div>
    </div>

    <div class="ub-container">

        <div class="row">
            <div class="col-md-3">

                <div class="ub-menu simple margin-bottom">
                    <a class="title @if($catRoot['url']==\ModStart\Core\Input\Request::path()) active @endif"
                       href="{{modstart_web_url($catRoot['url'])}}">全部</a>
                    @foreach($catRootChildren as $c)
                        <a class="title @if(\ModStart\Core\Input\Request::path()==$c['url']) active @endif"
                           href="{{modstart_web_url($c['url'])}}">{{$c['title']}}</a>
                    @endforeach
                </div>

            </div>
            <div class="col-md-9">
                <div class="tw-rounded">
                    @if(empty($records))
                        <div class="ub-empty tw-my-20">
                            <div class="icon">
                                <div class="iconfont icon-empty-box"></div>
                            </div>
                            <div class="text">暂无记录</div>
                        </div>
                    @else
                        <div class="ub-list-items">
                            <div class="row">
                                @foreach($records as $record)
                                    <div class="col-md-4 col-6">
                                        <div class="item-p">
                                            <a class="image" href="{{$record['_url']}}" style="padding:0.3125rem 0 0 0;">
                                                <div class="cover contain ub-cover-1-1"
                                                     style="width:90%;margin:0 auto;background-image:url({{\ModStart\Core\Assets\AssetsUtil::fix($record['cover'])}});"></div>
                                            </a>
                                            <a class="title" href="{{$record['_url']}}">{{$record['title']}}</a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="ub-page">
                            {!! $pageHtml !!}
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>

@endsection





