<div class="container-xxl grow container-p-y">
    <form class="accessprivilege-form" method="POST" autocomplete="nope">
        <div class="row justify-content-center">
            <div class="col-6">
                <div class="card">
                <div class="card-header sticky-element bg-label-secondary d-flex justify-content-sm-between align-items-sm-center flex-column flex-sm-row">
                    <h5 class="card-title mb-sm-0 me-2">ACCESS PRIVILEGE</h5>
                    <input type="hidden" name="trans_type" id="trans_type" value="New">
                </div>
                <div class="card-body pt-3 px-2">
                    <div class="row">
                        <div class="col-lg-12 mx-auto">
                            <div class="row g-2">
                            <!-- Staff Clinic Selection -->
                            <div class="col-md-6">
                                <label for="empid" class="form-label">Staff Clinic</label>
                                <select id="empid" class="select2 form-select form-select-sm" data-allow-clear="true" required>
                                    <option></option>
                                </select>
                            </div>

                            <!-- User Type -->
                            <div class="col-md-6">
                                <label for="usertype" class="form-label">User Type</label>
                                <select id="usertype" class="select2 form-select form-select-sm" data-allow-clear="true" required>
                                    <option></option>
                                    <option value="Regular">Regular</option>
                                    <option value="Master">Master</option>
                                    <option value="Admin">Admin</option>
                                </select>
                            </div>

                            <!-- Permission Settings Header -->
                            <div class="col-12">
                                <div class="border-bottom mb-1" style="height: 1px;"></div>
                            </div>

                            <!-- Diagnostics -->
                            <div class="col-md-4">
                                <label for="diagnostics" class="form-label">Diagnostics</label>
                                <select id="diagnostics" class="select2 form-select form-select-sm" data-allow-clear="true" required>
                                    <option></option>
                                    <option value="Full">Full</option>
                                    <option value="View">View</option>
                                    <option value="Restricted">Restricted</option>
                                </select>
                            </div>

                            <!-- Clinic Staff -->
                            <div class="col-md-4">
                                <label for="clinicstaff" class="form-label">Clinic Staff</label>
                                <select id="clinicstaff" class="select2 form-select form-select-sm" data-allow-clear="true" required>
                                    <option></option>
                                    <option value="Full">Full</option>
                                    <option value="View">View</option>
                                    <option value="Restricted">Restricted</option>
                                </select>
                            </div>

                            <!-- Patient Registry -->
                            <div class="col-md-4">
                                <label for="patientregistry" class="form-label">Patient Registry</label>
                                <select id="patientregistry" class="select2 form-select form-select-sm" data-allow-clear="true" required>
                                    <option></option>
                                    <option value="Full">Full</option>
                                    <option value="View">View</option>
                                    <option value="Restricted">Restricted</option>
                                </select>
                            </div>

                            <!-- Laboratory Assays -->
                            <div class="col-md-4">
                                <label for="laboratoryassays" class="form-label">Laboratory Assays</label>
                                <select id="laboratoryassays" class="select2 form-select form-select-sm" data-allow-clear="true" required>
                                    <option></option>
                                    <option value="Full">Full</option>
                                    <option value="View">View</option>
                                    <option value="Restricted">Restricted</option>
                                </select>
                            </div>

                            <!-- Reports -->
                            <div class="col-md-4">
                                <label for="reports" class="form-label">Reports</label>
                                <select id="reports" class="select2 form-select form-select-sm" data-allow-clear="true" required>
                                    <option></option>
                                    <option value="Full">Full</option>
                                    <option value="View">View</option>
                                    <option value="Restricted">Restricted</option>
                                </select>
                            </div>

                            <!-- Access Privilege -->
                            <div class="col-md-4">
                                <label for="accessprivilege" class="form-label">Access Privilege</label>
                                <select id="accessprivilege" class="select2 form-select form-select-sm" data-allow-clear="true" required>
                                    <option></option>
                                    <option value="Full">Full</option>
                                    <option value="View">View</option>
                                    <option value="Restricted">Restricted</option>
                                </select>
                            </div>
                        </div>

                        <div class="demo-inline-spacing mt-4">
                            <button type="button" class="btn btn-outline-primary btn-sm" id="btn-new">
                                <span class="icon-xs icon-base ti tabler-file me-2"></span>New
                            </button>
                            <button type="button" class="btn btn-outline-success btn-sm" id="btn-save">
                                <span class="icon-xs icon-base ti tabler-star me-2"></span>Save
                            </button>
                            <button type="button" 
                                class="btn btn-outline-info btn-sm" 
                                id="btn-search"
                                data-bs-toggle="modal" 
                                data-bs-target="#modal-search-accessprivilege">
                                <span class="icon-xs icon-base ti tabler-search me-2"></span>Search
                            </button>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<div class="modal fade" id="modal-search-accessprivilege" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalCenterTitle">ACCESS PRIVILEGE</h5>
                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <table class="table table-striped table-bordered table-hover table-sm accessprivilegeListTable">
                     <thead style="background-color: transparent;">
                         <tr>
                             <th style="width: 0%; padding: 0; border: none;"></th>
                             <th style="width: 15%;">Clinic Staff</th>
                             <th style="width: 8%;">User Type</th>
                             <th style="width: 8%;">Diagnostics</th>
                             <th style="width: 8%;">Clinic Staff</th>
                             <th style="width: 10%;">Patient Registry</th>
                             <th style="width: 8%;">Lab Assays</th>
                             <th style="width: 8%;">Reports</th>
                             <th style="width: 8%;">Access</th>
                             <th style="width: 8%;">Action</th>
                         </tr>
                     </thead>
                    <tbody class="table-group-divider">

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .accessprivilegeListTable {
        border-collapse: collapse;
        font-size: 0.875rem;
    }
    .accessprivilegeListTable th,
    .accessprivilegeListTable td {
        border: 1px solid #dee2e6 !important;
        padding: 0.5rem;
    }
    .accessprivilegeListTable th {
        border: 1px solid #dee2e6 !important;
        font-weight: 600;
    }
    .accessprivilegeListTable tbody tr,
    .accessprivilegeListTable tbody tr:nth-of-type(odd),
    .accessprivilegeListTable tbody tr:nth-of-type(even),
    .accessprivilegeListTable.table-striped > tbody > tr:nth-of-type(odd) > * {
        background-color: transparent !important;
    }
    .accessprivilegeListTable.table-striped > tbody > tr:nth-of-type(odd) {
        --bs-table-striped-bg: transparent !important;
    }
</style>