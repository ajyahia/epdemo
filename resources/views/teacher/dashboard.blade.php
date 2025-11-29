<x-layout>
    <x-slot:title>لوحة تحكم المعلم</x-slot:title>
    <x-slot:heading>لوحة تحكم المعلم</x-slot:heading>

    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">مرحباً {{ $teacher->name }}</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-0">مرحباً بك في لوحة تحكم المعلم. يمكنك الوصول إلى حسابك من القائمة الجانبية.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>

