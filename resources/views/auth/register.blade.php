
@extends('layouts.app')

@section('title', 'إنشاء حساب')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-custom border-0 rounded-custom">
                <div class="card-header bg-success text-white text-center py-4">
                    <h3 class="mb-0"><i class="fas fa-user-plus me-2"></i>إنشاء حساب جديد</h3>
                </div>
                <div class="card-body p-5">
                    <form id="registerForm">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="name" class="form-label">الاسم الكامل</label>
                                    <input type="text" class="form-control" id="name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="email" class="form-label">البريد الإلكتروني</label>
                                    <input type="email" class="form-control" id="email" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="password" class="form-label">كلمة المرور</label>
                                    <input type="password" class="form-control" id="password" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="password_confirmation" class="form-label">تأكيد كلمة المرور</label>
                                    <input type="password" class="form-control" id="password_confirmation" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="university" class="form-label">الجامعة</label>
                                    <input type="text" class="form-control" id="university">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="student_id" class="form-label">الرقم الجامعي</label>
                                    <input type="text" class="form-control" id="student_id">
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-success w-100 py-2">
                            <i class="fas fa-user-plus me-2"></i>إنشاء حساب
                        </button>
                    </form>
                    
                    <div class="text-center mt-4">
                        <p class="text-muted">لديك حساب بالفعل؟ 
                            <a href="{{ route('login') }}" class="text-success text-decoration-none">تسجيل الدخول</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
document.getElementById('registerForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = {
        name: document.getElementById('name').value,
        email: document.getElementById('email').value,
        password: document.getElementById('password').value,
        university: document.getElementById('university').value,
        student_id: document.getElementById('student_id').value
    };
    
    console.log('بيانات التسجيل:', formData);
    alert('سيتم دمج نظام التسجيل مع Laravel لاحقاً');
});
</script>
@endsection
@endsection
