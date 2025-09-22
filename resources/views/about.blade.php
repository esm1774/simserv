
@extends('layouts.app')

@section('title', 'من نحن')

@section('content')
<div class="container section-padding">
    <div class="row align-items-center">
        <div class="col-lg-6">
            <div class="section-title text-start">
                <h2>من نحن</h2>
                <p class="text-muted">منصة متكاملة تهدف إلى دعم الطلاب في رحلتهم الأكاديمية</p>
            </div>
            
            <div class="about-content">
                <p>نحن منصة طلابية متكاملة نقدم مجموعة واسعة من الخدمات المصممة خصيصاً لتلبية احتياجات الطلاب في مختلف المجالات.</p>
                
                <div class="mt-4">
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-check-circle text-success me-3 fs-5"></i>
                        <span>خدمات طباعة عالية الجودة</span>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-check-circle text-success me-3 fs-5"></i>
                        <span>مساعدة في الأبحاث والواجبات</span>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-check-circle text-success me-3 fs-5"></i>
                        <span>تصميم وتطوير احترافي</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-6">
            <div class="about-image text-center">
                <img src="https://via.placeholder.com/500x400/2c5aa0/ffffff?text=خدمات+الطلاب" 
                     alt="من نحن" class="img-fluid rounded-custom shadow-custom">
            </div>
        </div>
    </div>
</div>
@endsection
