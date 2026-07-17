
<body class="bg-gradient-primary">

    <div class="container">

        <div class="card o-hidden border-0 shadow-lg col-lg-6 my-5 mx-auto">
            <div class="card-body p-0">
                <!-- Nested Row within Card Body -->
                <div class="row">
                   
                    <div class="col-lg">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-4">Buat Akun!</h1>
                            </div>
                            <form class="user" action="<?php echo base_url('registrasi/index')?>" method="post">
                                
                                        <div class="form-group">
                                        <input type="text" class="form-control form-control-user" id="exampleFirstName"
                                            placeholder="Masukkan Nama" name="nama">
                                        <?php echo form_error('nama','<div class="text-danger small">','</div>') ?>
                                        
                                        </div>                                        
  
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-user" id="exampleInputEmail"
                                        placeholder="Masukkan Username" name="username">
                                        <?php echo form_error('username','<div class="text-danger small">','</div>') ?>
                                        
                                </div>

                                <div class="form-group row">
                                    <div class="col-sm-6 mb-3 mb-sm-0">
                                        <input type="password" class="form-control form-control-user"
                                            id="exampleInputPassword" placeholder="Masukkan Password" name="pasword1">
                                            <?php echo form_error('pasword1','<div class="text-danger small">','</div>') ?>
                                        
                                    </div>
                                    <div class="col-sm-6">
                                        <input type="password" class="form-control form-control-user"
                                            id="exampleRepeatPassword" placeholder="Ulangi Password" name="pasword2">
                                            <?php echo form_error('pasword2','<div class="text-danger small">','</div>') ?>
                                        
                                    </div>
                                </div>
                                <button class="form-control btn btn-primary " type="submit">
                                        <i class="fas fa-user"></i> Register Akun
                                        </button>
                                
                            </form>
                            <hr>
                            
                            <div class="text-center">
                                <a class="small" href="<?php echo base_url('auth/login') ?>">Already have an account? Login!</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    