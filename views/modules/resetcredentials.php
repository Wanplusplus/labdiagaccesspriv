<div class="container-xxl grow container-p-y">
    <form class="staff-form" method="POST" autocomplete="nope">
        <div class="row justify-content-center">
            <div class="col-4">
                <div class="card">
                <div class="card-header sticky-element bg-label-secondary d-flex justify-content-sm-between align-items-sm-center flex-column flex-sm-row">
                    <h5 class="card-title mb-sm-0 me-2">RESET CREDENTIALS</h5>
                    <input type="hidden" name="encodedby" id="encodedby" value="<?php echo $_SESSION["empid"];?>">
                    <input type="hidden" name="trans_type" id="trans_type" value="New">
                </div>
                <div class="card-body pt-12">
                    <div class="row">
                        <div class="col-lg-12 mx-auto">
                            <div class="row g-6">
                                <div class="col-md-12">
                                    <div class="mb-6 form-control-validation">
                                <label for="email" class="form-label">Username</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="currentuser"
                                    name="currentuser"
                                    placeholder="Enter your current username"
                                    autofocus />
                                </div>
                                <div class="mb-6 form-password-toggle form-control-validation">
                                <label class="form-label" for="password">Password</label>
                                <div class="input-group input-group-merge">
                                    <input
                                    type="text"
                                    id="currentpass"
                                    class="form-control"
                                    placeholder="Enter current password"
                                    aria-describedby="password" />
                                    <span class="input-group-text cursor-pointer"><i class="icon-base ti tabler-eye-off"></i></span>
                                </div>
                                </div>
                                </div>

                                <button type="button" class="btn btn-outline-primary" id="btn-validate">
                                    <span class="icon-xs icon-base ti tabler-file me-2"></span>Validate
                                </button>


                                <div class="col-md-12">
                                <div class="mb-6 form-control-validation">
                            <label for="email" class="form-label">Username</label>
                            <input
                                type="text"
                                class="form-control"
                                id="newuser"
                                name="newuser"
                                placeholder="Enter new username"
                                autofocus
                                disabled />
                            </div>
                            <div class="mb-6 form-password-toggle form-control-validation">
                            <label class="form-label" for="password">Password</label>
                            <div class="input-group input-group-merge">
                                <input
                                type="text"
                                id="newpass"
                                class="form-control"
                                name="newpass"
                                placeholder="enter new password"
                                disabled
                                aria-describedby="password" />
                                <span class="input-group-text cursor-pointer"><i class="icon-base ti tabler-eye-off"></i></span>
                            </div>
                            </div>
                            </div>
                                <button disabled type="button" class="btn btn-outline-primary" id="btn-reset">
                                    <span class="icon-xs icon-base ti tabler-file me-2"></span>Reset Account
                                </button>
                            </div>
            </div>
        </div>
    </div>
</div>