@extends('layouts.index')

@section('title', 'Arrondissement')
@section('toolbar')
    <!--begin::Page title-->
    <div class="flex-grow-1 flex-shrink-0 me-5">

        <div data-kt-swapper="true" data-kt-swapper-mode="prepend"
            data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
            class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
           
            <h1 class="d-flex align-items-center text-dark fw-bolder my-1 fs-3">Liste des arronddissement
                
                <span class="h-20px border-gray-200 border-start ms-3 mx-2"></span>
             
            </h1>
        </div>
    </div>

@endsection
@section('content')
    <div id="kt_content_container" class="container-xxl">

        <div class="tab-content">
            <!--begin::Tab pane-->

            <!--begin::Row-->
            <div class="row g-6 g-xl-9">


                <!--begin::Col-->
                <div class="col-md-6 col-xxl-4">
                    <!--begin::Card-->
                    <div class="card ">
                        <!--begin::Card body-->
                        <div class="card-body d-flex flex-center flex-column pt-12 p-9">
                            <!--begin::Avatar-->
                            <div class="symbol symbol-65px symbol-circle mb-5">
                                <img src="/metronic8/demo6/assets/media//avatars/300-2.jpg" alt="image">
                                <div
                                    class="bg-success position-absolute border border-4 border-body h-15px w-15px rounded-circle translate-middle start-100 top-100 ms-n3 mt-n3">
                                </div>
                            </div>
                            <!--end::Avatar-->

                            <!--begin::Name-->
                            <a href="#" class="fs-4 text-gray-800 text-hover-primary fw-bold mb-0">Karina Clark</a>
                            <!--end::Name-->

                            <!--begin::Position-->
                            <div class="fw-semibold text-gray-500 mb-6">Art Director at Novica Co.</div>
                            <!--end::Position-->

                            <!--begin::Info-->
                            <div class="d-flex flex-center flex-wrap">
                                <!--begin::Stats-->
                                <div class="border border-gray-300 border-dashed rounded min-w-80px py-3 px-4 mx-2 mb-3">
                                    <div class="fs-6 fw-bold text-gray-700">$14,560</div>
                                    <div class="fw-semibold text-gray-500">Earnings</div>
                                </div>
                                <!--end::Stats-->

                                <!--begin::Stats-->
                                <div class="border border-gray-300 border-dashed rounded min-w-80px py-3 px-4 mx-2 mb-3">
                                    <div class="fs-6 fw-bold text-gray-700">23</div>
                                    <div class="fw-semibold text-gray-500">Tasks</div>
                                </div>
                                <!--end::Stats-->

                                <!--begin::Stats-->
                                <div class="border border-gray-300 border-dashed rounded min-w-80px py-3 px-4 mx-2 mb-3">
                                    <div class="fs-6 fw-bold text-gray-700">$236,400</div>
                                    <div class="fw-semibold text-gray-500">Sales</div>
                                </div>
                                <!--end::Stats-->
                            </div>
                            <!--end::Info-->

                        </div>
                        <!--end::Card body-->
                    </div>
                    <!--end::Card-->
                </div>
                <!--end::Col-->
            </div>
            <!--end::Row-->
            <!--end::Tab pane-->

        </div>
    </div>
@endsection
@push('scripts')

@endpush