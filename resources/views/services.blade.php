

@extends('layouts.app')

@section('title', 'الخدمات')

@section('content')
<div class="container section-padding">
    <div class="section-title">
        <h2>خدماتنا</h2>
        <p>نقدم مجموعة متكاملة من الخدمات المصممة خصيصاً لاحتياجات الطلاب</p>
    </div>
    
    <div class="row">
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-print"></i>
                </div>
                <h4>خدمات الطباعة</h4>
                <p>طباعة المستندات، الأبحاث، العروض التقديمية بجودة عالية</p>
                <a href="#" class="btn btn-primary-custom mt-3">اطلب الآن</a>
            </div>
        </div>
        
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-book"></i>
                </div>
                <h4>مساعدة دراسية</h4>
                <p>مساعدة في إنجاز الواجبات، الأبحاث، والمشاريع الأكاديمية</p>
                <a href="#" class="btn btn-primary-custom mt-3">اطلب الآن</a>
            </div>
        </div>
        
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-globe"></i>
                </div>
                <h4>خدمات الإنترنت</h4>
                <p>خدمات ناجز، بنك التنمية، جميع المواقع</p>
                <a href="#" class="btn btn-primary-custom mt-3">اطلب الآن</a>
            </div>
        </div>
        
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-palette"></i>
                </div>
                <h4>خدمات التصميم</h4>
                <p>تصميم جرافيك، شعارات، وعروض تقديمية احترافية</p>
                <a href="#" class="btn btn-primary-custom mt-3">اطلب الآن</a>
            </div>
        </div>
        
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-code"></i>
                </div>
                <h4>خدمات البرمجة</h4>
                <p>تطوير تطبيقات، برامج، ومشاريع تخرج</p>
                <a href="#" class="btn btn-primary-custom mt-3">اطلب الآن</a>
            </div>
        </div>
    </div>
</div>
@endsection