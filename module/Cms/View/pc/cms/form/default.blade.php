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
                <a href="{{modstart_web_url($c['url'])}}">{{$c['title']}}</a>
            @endforeach
        </div>
    </div>

    <div class="ub-container margin-bottom">
        <div class="ub-content-bg tw-p-3 tw-rounded-lg">
            @if(!MCms::canVisitCat($cat))
                <div class="ub-alert danger margin-bottom-remove">
                    <i class="iconfont icon-warning tw-text-xl"></i>
                    您没有权限访问该栏目
                </div>
            @else
                <form action="?" method="post" data-ajax-form>
                    <div class="ub-form">
                        @if(!empty($cat['_model']['_customFields']))
                            @foreach($cat['_model']['_customFields'] as $customField)
                                <div class="line">
                                    <div class="label">
                                        @if($customField['isRequired'])
                                            <span>*</span>
                                        @endif
                                        {{$customField['title']}}：
                                    </div>
                                    <div class="field">
                                        <?php $f = \Module\Cms\Field\CmsField::getByNameOrFail($customField['fieldType']); ?>
                                        {!! $f->renderForUserInput($customField) !!}
                                    </div>
                                </div>
                            @endforeach
                        @endif
                        <div class="line">
                            <div class="label">
                                <span>*</span>
                                内容：
                            </div>
                            <div class="field">
                                <textarea class="form" style="height:3.75rem;" name="content"></textarea>
                            </div>
                        </div>
                        @if(!empty($cat['captchaProvider']))
                            <div class="line">
                                <div class="label">&nbsp;</div>
                                <div class="field">
                                    <div class="tw-w-96">
                                        {!! \Module\Vendor\Provider\Captcha\CaptchaProvider::get($cat['captchaProvider'])->render() !!}
                                    </div>
                                </div>
                            </div>
                        @endif
                        <div class="line">
                            <div class="label">&nbsp;</div>
                            <div class="field">
                                <button type="submit" class="btn btn-primary">提交</button>
                            </div>
                        </div>
                    </div>
                </form>
            @endif
        </div>
    </div>

@endsection

