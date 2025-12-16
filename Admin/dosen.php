 <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <!--begin::Col-->
              <div class="col-sm-6"><h3 class="mb-0">Dasboard Dosen</h3></div>
              <!--end::Col-->
              <!--begin::Col-->
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                  <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Dasboad Dosen</li>
                </ol>
              </div>
              <!--end::Col-->
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <!--begin::Col-->
              <div class="col-12">
                <!--begin::Card-->
                <div class="card">
                  <!--begin::Card Header-->
                  <div class="card-header">
                    <!--begin::Card Title-->
                    <h3 class="card-title">Dashboard Mahasiswa</h3>
                    <!--end::Card Title-->
                    <!--begin::Card Toolbar-->
                    <div class="card-tools">
                      <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                        <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                        <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                      </button>
                      <button
                        type="button"
                        class="btn btn-tool"
                        data-lte-toggle="card-remove"
                        title="Remove"
                      >
                        <i class="bi bi-x-lg"></i>
                      </button>
                    </div>
                    <!--end::Card Toolbar-->
                  </div>
                  <!--end::Card Header-->
                  <!--begin::Card Body-->
                  <div class="card-body">
                    <table class="table table-striped table-hover">
                      <thead>
                        <tr><th>No</th><th>NIM</th><th>Prodi</th><th>Opsi</th></tr>
                      </thead>
                      <tbody>
                        <?php
                        foreach ($data as $d){
                          $no++;
                          if($d['prodi']==1){
                            $prodi="INF";
                          }elseif($d['prodi']==2){
                            $prodi="ARS";
                          }else{
                            $prodi="Tidak di ketahui!!";
                          }
                          echo"<tr><td>$no</td><td>$d[nim]</td><td>$d[nama]</td><td>$d[prodi]</td>
                          <td>$prodi</td>
                          <td>
                          <a href='#' class='btn btn-xs btn-info'>Detail</a>
                          <a href='#' class='btn btn-xs btn-warning'>Edit</a>
                          <a href='#' class='btn btn-xs btn-danger'>Delete</a>
                          </td></tr>";
                        }
                        ?>
                      </tbody>
                    </table>



                    <!--begin::Row-->
                    <div class="row">
                     
                      <!--begin::Col-->
                      <div class="col-md-3">
                        <h3>Welcome</h3>
                      </div>
                      <!--end::Col-->
                      <!--begin::Col-->
                      <div class="col-md-6"><div id="sidebar-color-code" class="w-100"></div></div>
                      <!--end::Col-->
                    </div>
                    <!--end::Row-->
                  </div>
                  <!--end::Card Body-->
                  
                </div>
                <!--end::Card-->
                
               
                  <!--begin::Card Footer-->
                  <div class="card-footer">
                   
                  </div>
                  <!--end::Card Footer-->
                </div>
                <!--end::Card-->
              </div>
              <!--end::Col-->
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->
      </main>