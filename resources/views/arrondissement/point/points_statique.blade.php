<div id="kt_accordion_points_statique_body" class="accordion-collapse collapse"
aria-labelledby="kt_accordion_points_statique_header" data-bs-parent="#kt_accordion_sections">
<div class="accordion-body">
    <p class="text-gray-600 mb-7">Saisissez les points statiques avec leur nom, latitude et longitude</p>
    
    <!--begin::Container pour les points statiques-->
    <div id="points-statique-container">
        <!--begin::Ligne de point statique (template)-->
        <div class="point-statique-row mb-5 border rounded p-5" data-index="0">
            <div class="row g-5">
                <!--begin::Nom-->
                <div class="col-md-4">
                    <div class="fv-row">
                        <label class="form-label fw-bold required">Nom</label>
                        <input type="text" name="points_statique[0][nom]" 
                            class="form-control form-control-solid" 
                            placeholder="Ex: Point 1" required />
                    </div>
                </div>
                <!--end::Nom-->
                
                <!--begin::Latitude-->
                <div class="col-md-4">
                    <div class="fv-row">
                        <label class="form-label fw-bold required">Latitude</label>
                        <input type="text" name="points_statique[0][latitude]" 
                            class="form-control form-control-solid" 
                            placeholder="Ex: 6.4969" required />
                    </div>
                </div>
                <!--end::Latitude-->
                
                <!--begin::Longitude-->
                <div class="col-md-3">
                    <div class="fv-row">
                        <label class="form-label fw-bold required">Longitude</label>
                        <input type="text" name="points_statique[0][longitude]" 
                            class="form-control form-control-solid" 
                            placeholder="Ex: 2.6289" required />
                    </div>
                </div>
                <!--end::Longitude-->
                
                <!--begin::Actions-->
                <div class="col-md-1 d-flex align-items-end">
                    <button type="button" class="btn btn-icon btn-danger btn-sm remove-point-statique" title="Supprimer cette ligne">
                        <span class="svg-icon svg-icon-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path opacity="0.3" d="M6 19.7C5.7 19.7 5.5 19.6 5.3 19.4C5.1 19.2 5 19 5 18.7V6H4V4H9V3H15V4H20V6H19V18.8C19 19.1 18.9 19.3 18.7 19.5C18.5 19.7 18.3 19.8 18 19.8H6V19.7ZM17 6H7V18H17V6Z" fill="black"/>
                                <path d="M9.79289 9.79289C10.1834 9.40237 10.8166 9.40237 11.2071 9.79289L12 10.5858L12.7929 9.79289C13.1834 9.40237 13.8166 9.40237 14.2071 9.79289C14.5976 10.1834 14.5976 10.8166 14.2071 11.2071L13.4142 12L14.2071 12.7929C14.5976 13.1834 14.5976 13.8166 14.2071 14.2071C13.8207 14.5935 13.192 14.5935 12.8056 14.2071L12 13.4142L11.1944 14.2071C10.808 14.5935 10.1793 14.5935 9.79289 14.2071C9.40237 13.8166 9.40237 13.1834 9.79289 12.7929L10.5858 12L9.79289 11.2071C9.40237 10.8166 9.40237 10.1834 9.79289 9.79289Z" fill="black"/>
                            </svg>
                        </span>
                    </button>
                </div>
                <!--end::Actions-->
            </div>
        </div>
        <!--end::Ligne de point statique-->
    </div>
    <!--end::Container pour les points statiques-->
    
    <!--begin::Bouton Ajouter-->
    <div class="d-flex justify-content-start mt-5">
        <button type="button" class="btn btn-primary" id="btn-add-point-statique">
            <span class="svg-icon svg-icon-2 me-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path opacity="0.3" d="M19 22H5C4.4 22 4 21.6 4 21V3C4 2.4 4.4 2 5 2H14L20 8V21C20 21.6 19.6 22 19 22ZM16 13H13V10C13 9.4 12.6 9 12 9C11.4 9 11 9.4 11 10V13H8C7.4 13 7 13.4 7 14C7 14.6 7.4 15 8 15H11V18C11 18.6 11.4 19 12 19C12.6 19 13 18.6 13 18V15H16C16.6 15 17 14.6 17 14C17 13.4 16.6 13 16 13Z" fill="black"/>
                    <path d="M15 8H20L14 2V7C14 7.6 14.4 8 15 8Z" fill="black"/>
                </svg>
            </span>
            Ajouter un point
        </button>
    </div>
    <!--end::Bouton Ajouter-->

    <!--begin::Actions pour Points Statique-->
    <div class="d-flex justify-content-end mt-5">
        <button type="button" class="btn btn-success" id="btn_save_points_statique">
            <span class="indicator-label">
                <span class="svg-icon svg-icon-2 me-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none">
                        <path opacity="0.3"
                            d="M19 22H5C4.4 22 4 21.6 4 21V3C4 2.4 4.4 2 5 2H14L20 8V21C20 21.6 19.6 22 19 22ZM16 13H13V10C13 9.4 12.6 9 12 9C11.4 9 11 9.4 11 10V13H8C7.4 13 7 13.4 7 14C7 14.6 7.4 15 8 15H11V18C11 18.6 11.4 19 12 19C12.6 19 13 18.6 13 18V15H16C16.6 15 17 14.6 17 14C17 13.4 16.6 13 16 13Z"
                            fill="black" />
                        <path d="M15 8H20L14 2V7C14 7.6 14.4 8 15 8Z" fill="black" />
                    </svg>
                </span>
                Enregistrer cette section
            </span>
            <span class="indicator-progress d-none">Veuillez patienter...
                <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
            </span>
        </button>
    </div>
    <!--end::Actions pour Points Statique-->
</div>
</div>