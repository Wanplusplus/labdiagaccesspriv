<div class="container-xxl grow container-p-y">
    <form class="labassays-form" method="POST" autocomplete="nope">
        <div class="row justify-content-center">
            <div class="col-9">
                <div class="card">
                <div class="card-header sticky-element bg-label-secondary d-flex justify-content-sm-between align-items-sm-center flex-column flex-sm-row">
                    <h5 class="card-title mb-sm-0 me-2">LABORATORY ASSAYS</h5>
                    <input type="hidden" name="trans_type" id="trans_type" value="New">
                </div>
                <div class="card-body pt-12">
                    <div class="row">
                        <div class="col-lg-12 mx-auto">
                            <div class="row g-6">
                                <div class="col-md-2">
                                    <label class="form-label" for="code">Code</label>
                                    <input type="text" id="code" class="form-control" readonly/>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label" for="abbreviation">Abbreviation</label>
                                    <input type="text" id="abbreviation" class="form-control" required/>
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label" for="descsription">Description</label>
                                    <input type="text" id="descsription" class="form-control" required/>
                                </div> 

                                <div class="col-md-5">
                                    <label for="category" class="form-label">Category</label>
                                    <select id="category" class="select2 form-select" data-allow-clear="true" required>
                                        <option></option>
                                        <option value="Clinical Chemistry">Clinical Chemistry</option>
                                        <option value="Endocrinology">Endocrinology</option>
                                        <option value="Hematology">Hematology</option>
                                        <option value="Microbiology">Microbiology</option>
                                        <option value="Microscopy">Microscopy</option>
                                        <option value="Serology">Serology</option>
                                    </select>
                                </div>

                                <div class="col-md-2">
                                    <label for="type" class="form-label">Type</label>
                                    <select id="type" class="select2 form-select" data-allow-clear="true" required>
                                        <option></option>
                                        <option value="Culture">Culture</option>
                                        <option value="Panel">Panel</option>
                                        <option value="Single">Single</option>
                                        <option value="Staining">Staining</option>
                                    </select>
                                </div>

                                <div class="col-md-2">
                                    <label for="result" class="form-label">Result</label>
                                    <select id="result" class="select2 form-select" data-allow-clear="true" required>
                                        <option></option>
                                        <option value="Graded">Graded</option>
                                        <option value="Numeric">Numeric</option>
                                        <option value="Panel">Panel</option>
                                        <option value="Text">Text</option>
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <label for="specimen" class="form-label">Specimen</label>
                                    <select id="specimen" class="select2 form-select" data-allow-clear="true" required>
                                        <option></option>
                                        <option value="Blood">Blood</option>
                                        <option value="Sputum">Sputum</option>
                                        <option value="Sputum/Wound">Sputum/Wound</option>
                                        <option value="Stool">Stool</option>
                                        <option value="Urine">Urine</option>
                                        <option value="Various">Various</option>
                                    </select>
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label" for="unit">Unit</label>
                                    <input type="text" id="unit" class="form-control" required/>
                                </div> 

                                <div class="col-md-2">
                                    <label class="form-label" for="price">Price</label>
                                    <input type="number" id="price" class="form-control" required/>
                                </div> 

                                <div class="col-md-8">
                                    <label class="form-label" for="Remarks">Remarks</label>
                                    <input type="text" id="Remarks" class="form-control" required/>
                                </div>


                            <div class="demo-inline-spacing">
                                <button type="button" class="btn btn-outline-primary" id="btn-new">
                                    <span class="icon-xs icon-base ti tabler-file me-2"></span>New
                                </button>
                                <button type="button" class="btn btn-outline-success" id="btn-save">
                                    <span class="icon-xs icon-base ti tabler-star me-2"></span>Save
                                </button>
                                <button type="button" 
                                    class="btn btn-outline-info" 
                                    id="btn-search"
                                    data-bs-toggle="modal" 
                                    data-bs-target="#modal-search-patient">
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

<div class="modal fade" id="modal-search-patient" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalCenterTitle">LABORATORY ASSAYS</h5>
                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>

            <div class="modal-body">
                        <table class="table table-striped table-bordered table-hover table-sm labassaysListTable">
                            <thead style="background-color: transparent;">
                                <tr>
                                    <th style="width: 30%;">Description</th>
                                    <th style="width: 12%;">Code</th>
                                    <th style="width: 20%;">Category</th>
                                    <th style="width: 12%;">Specimen</th>
                                    <th style="width: 10%;">Price</th>
                                    <th style="width: 8%; text-align: center;">ACT</th>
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
    .labassaysListTable {
        border-collapse: collapse;
    }
    .labassaysListTable th,
    .labassaysListTable td {
        border: 1px solid #dee2e6 !important;
    }
    .labassaysListTable th {
        border: 1px solid #dee2e6 !important;
    }
    .labassaysListTable tbody tr,
    .labassaysListTable tbody tr:nth-of-type(odd),
    .labassaysListTable tbody tr:nth-of-type(even),
    .labassaysListTable.table-striped > tbody > tr:nth-of-type(odd) > * {
        background-color: transparent !important;
    }
    .labassaysListTable.table-striped > tbody > tr:nth-of-type(odd) {
        --bs-table-striped-bg: transparent !important;
    }
</style>
