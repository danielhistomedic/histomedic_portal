  <!-- start: sidebar -->
  <aside id="sidebar-left" class="sidebar-left">

      <div class="sidebar-header">
          <div class="sidebar-title text-secondary">
              Gestión Hospitalaria
          </div>
          <div class="sidebar-toggle d-none d-md-block" data-toggle-class="sidebar-left-collapsed" data-target="html" data-fire-event="sidebar-left-toggle">
              <i class="fas fa-bars" aria-label="Toggle sidebar"></i>
          </div>
      </div>

      <div class="nano">

          <div class="nano-content">

              <nav id="menu" class="nav-main" role="navigation">

                  <ul class="nav nav-main">

                      <!-- Seguridad -->
                      <?php if (
                            ($data['permisos'][MOD_USUARIOS]['r'] ?? false) ||
                            ($data['permisos'][MOD_ROLES]['r'] ?? false)
                        ) {
                        ?>
                          <li class="nav-parent border-bottom <?php if (
                                                                    $data['menu'] == MOD_USUARIOS ||
                                                                    $data['menu'] == MOD_ROLES
                                                                ) {
                                                                    echo "nav-expanded nav-active";
                                                                } ?>">
                              <a class="nav-link" href="#">
                                  <i class="fa-sharp fa-light fa-lock-keyhole"></i>
                                  <span>Seguridad</span>
                              </a>
                              <ul class="nav nav-children ">

                                  <?php if (
                                        ($data['permisos'][MOD_USUARIOS]['r'] ?? false)
                                    ) { ?>
                                      <li class="<?= ($data['menu'] == MOD_USUARIOS) ? "nav-active" : ""; ?>">
                                          <a class="nav-link" href="<?= base_url(); ?>/usuarios">
                                              Usuarios
                                          </a>
                                      </li>
                                  <?php }  ?>

                                  <?php if (
                                        ($data['permisos'][MOD_ROLES]['r'] ?? false)
                                    ) { ?>
                                      <li class="<?= ($data['menu'] == MOD_ROLES) ? "nav-active" : ""; ?>">
                                          <a class="nav-link" href="<?= base_url(); ?>/roles">
                                              Roles
                                          </a>
                                      </li>
                                  <?php }  ?>

                              </ul>
                          </li>
                      <?php }  ?>

                      <!-- Area Medica -->
                      <?php if (
                            ($data['permisos'][MOD_CONSULTAS]['r'] ?? false) ||
                            ($data['permisos'][MOD_CIRUGIAS]['r'] ?? false) ||
                            ($data['permisos'][MOD_CENSO]['r'] ?? false) ||
                            ($data['permisos'][MOD_EXPEDIENTE]['r'] ?? false)
                        ) {
                        ?>
                          <li class="nav-parent border-bottom <?php if (
                                                                    $data['menu'] == MOD_CONSULTAS ||
                                                                    $data['menu'] == MOD_CENSO ||
                                                                    $data['menu'] == MOD_CIRUGIAS ||
                                                                    $data['menu'] == MOD_EXPEDIENTE
                                                                ) {
                                                                    echo "nav-expanded nav-active";
                                                                } ?>">
                              <a class="nav-link" href="#">
                                  <i class="fa-sharp fa-light fa-user-doctor"></i>
                                  <span>Gestión Médica</span>
                              </a>
                              <ul class="nav nav-children ">

                                  <?php if (
                                        ($data['permisos'][MOD_CENSO]['r'] ?? false)
                                    ) { ?>
                                      <li class="<?= ($data['menu'] == MOD_CENSO) ? "nav-active" : ""; ?>">
                                          <a class="nav-link" href="<?= base_url(); ?>/censo">
                                              Censo Hospitalizados
                                          </a>
                                      </li>
                                  <?php }  ?>

                                  <?php if (
                                        ($data['permisos'][MOD_CIRUGIAS]['r'] ?? false)
                                    ) { ?>
                                      <li class="<?= ($data['menu'] == MOD_CIRUGIAS) ? "nav-active" : ""; ?>">
                                          <a class="nav-link" href="<?= base_url(); ?>/cirugias">
                                              Programacion de Cirugias
                                          </a>
                                      </li>
                                  <?php }  ?>

                                  <?php if (
                                        ($data['permisos'][MOD_CONSULTAS]['r'] ?? false)
                                    ) { ?>
                                      <li class="<?= ($data['menu'] == MOD_CONSULTAS) ? "nav-active" : ""; ?>">
                                          <a class="nav-link" href="<?= base_url(); ?>/cirugias">
                                              Consulta de Citas
                                          </a>
                                      </li>
                                  <?php }  ?>

                                  <?php if (
                                        ($data['permisos'][MOD_EXPEDIENTE]['r'] ?? false)
                                    ) { ?>
                                      <li class="<?= ($data['menu'] == MOD_EXPEDIENTE) ? "nav-active" : ""; ?>">
                                          <a class="nav-link" href="<?= base_url(); ?>/expediente">
                                              Expediente Clínico
                                          </a>
                                      </li>
                                  <?php }  ?>

                              </ul>
                          </li>
                      <?php }  ?>


                      <!-- Area Administrativa -->
                      <?php if (
                            ($data['permisos'][MOD_CUENTAS]['r'] ?? false) ||
                            ($data['permisos'][MOD_SERVICIOS]['r'] ?? false) ||
                            ($data['permisos'][MOD_ACTIVO_FIJO]['r'] ?? false)
                        ) {
                        ?>
                          <li class="nav-parent border-bottom <?php if (
                                                                    $data['menu'] == MOD_CUENTAS ||
                                                                    $data['menu'] == MOD_SERVICIOS ||
                                                                    $data['menu'] == MOD_ACTIVO_FIJO
                                                                ) {
                                                                    echo "nav-expanded nav-active";
                                                                } ?>">
                              <a class="nav-link" href="#">
                                  <i class="fa-sharp fa-light fa-building-circle-check"></i>
                                  <span>Gestión Administrativa</span>
                              </a>
                              <ul class="nav nav-children ">

                                  <?php if (
                                        ($data['permisos'][MOD_CUENTAS]['r'] ?? false)
                                    ) { ?>
                                      <li class="<?= ($data['menu'] == MOD_CUENTAS) ? "nav-active" : ""; ?>">
                                          <a class="nav-link" href="<?= base_url(); ?>/cuentas">
                                              Estados de Cuenta
                                          </a>
                                      </li>
                                  <?php }  ?>

                                  <?php if (
                                        ($data['permisos'][MOD_SERVICIOS]['r'] ?? false)
                                    ) { ?>
                                      <li class="<?= ($data['menu'] == MOD_SERVICIOS) ? "nav-active" : ""; ?>">
                                          <a class="nav-link" href="<?= base_url(); ?>/serviciossistemas">
                                              Firma de Servicios
                                          </a>
                                      </li>
                                  <?php }  ?>

                                  <?php if (
                                         ($data['permisos'][MOD_ACTIVO_FIJO]['r'] ?? false) ||
                                         ($data['permisos'][MOD_SERVICIOS]['r'] ?? false)
                                     ) { ?>
                                      <li class="<?= ($data['menu'] == MOD_ACTIVO_FIJO) ? "nav-active" : ""; ?>">
                                          <a class="nav-link" href="<?= base_url(); ?>/activofijo">
                                              Activo Fijo
                                          </a>
                                      </li>
                                  <?php }  ?>

                              </ul>
                          </li>
                      <?php }  ?>

                      <!-- Catalogos -->

                      <!-- Tutoriales -->
                      <?php if (
                            ($data['permisos'][MOD_TUTORIALES_ALTA]['r'] ?? false) ||
                            ($data['permisos'][MOD_TUTORIALES_BUSCAR]['r'] ?? false)
                        ) {
                        ?>
                          <li class="nav-parent border-bottom <?php if (
                                                                    $data['menu'] == MOD_TUTORIALES_ALTA ||
                                                                    $data['menu'] == MOD_TUTORIALES_BUSCAR
                                                                ) {
                                                                    echo "nav-expanded nav-active";
                                                                } ?>">

                              <a class="nav-link" href="#">
                                  <i class="fa-sharp fa-light fa-notebook"></i>
                                  <span>Tutoriales</span>
                              </a>
                              <ul class="nav nav-children ">

                                  <?php if (
                                        ($data['permisos'][MOD_TUTORIALES_ALTA]['r'] ?? false)
                                    ) { ?>
                                      <li class="<?= ($data['menu'] == MOD_TUTORIALES_ALTA) ? "nav-active" : ""; ?>">
                                          <a class="nav-link" href="<?= base_url(); ?>/tutoriales/tutorialesAlta">
                                              Registrar Tutorial
                                          </a>
                                      </li>
                                  <?php }  ?>

                                  <?php if (
                                        ($data['permisos'][MOD_TUTORIALES_BUSCAR]['r'] ?? false)
                                    ) { ?>
                                      <li class="<?= ($data['menu'] == MOD_TUTORIALES_BUSCAR) ? "nav-active" : ""; ?>">
                                          <a class="nav-link" href="<?= base_url(); ?>/tutoriales/tutorialesBuscar">
                                              Consultar Tutoriales
                                          </a>
                                      </li>
                                  <?php }  ?>

                              </ul>
                          </li>
                      <?php }  ?>

                  </ul>

              </nav>

              <div class="sidebar-widget widget-tasks mt-4">
                  <p class="text-secondary">Version <?= VERSION_SYS ?></p>
              </div>

              <div class="d-none sidebar-widget widget-tasks">
                  <div class="widget-header">
                      <h6>Enlaces</h6>
                      <div class="widget-toggle">+</div>
                  </div>
                  <div class="widget-content">
                      <ul class="list-unstyled m-0">
                          <li><a target="_blank" href="<?= $data['configuracion']['url_tienda']  ?>">Ir a Tienda</a></li>
                          <!-- <li><a href="#">Tucson Template</a></li> -->
                          <!-- <li><a href="#">Porto Admin</a></li> -->
                      </ul>
                  </div>
              </div>

              <!-- <hr class="separator" /> -->

              <!-- <div class="sidebar-widget widget-stats">
                  <div class="widget-header">
                      <h6>Company Stats</h6>
                      <div class="widget-toggle">+</div>
                  </div>

                  <div class="widget-content">
                      <ul>
                          <li>
                              <span class="stats-title">Stat 1</span>
                              <span class="stats-complete">85%</span>
                              <div class="progress">
                                  <div class="progress-bar progress-bar-primary progress-without-number" role="progressbar" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100" style="width: 85%;">
                                      <span class="sr-only">85% Complete</span>
                                  </div>
                              </div>
                          </li>
                          <li>
                              <span class="stats-title">Stat 2</span>
                              <span class="stats-complete">70%</span>
                              <div class="progress">
                                  <div class="progress-bar progress-bar-primary progress-without-number" role="progressbar" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100" style="width: 70%;">
                                      <span class="sr-only">70% Complete</span>
                                  </div>
                              </div>
                          </li>
                          <li>
                              <span class="stats-title">Stat 3</span>
                              <span class="stats-complete">2%</span>
                              <div class="progress">
                                  <div class="progress-bar progress-bar-primary progress-without-number" role="progressbar" aria-valuenow="2" aria-valuemin="0" aria-valuemax="100" style="width: 2%;">
                                      <span class="sr-only">2% Complete</span>
                                  </div>
                              </div>
                          </li>
                      </ul>
                  </div>
              </div> -->
          </div>

          <script>
              // Maintain Scroll Position
              if (typeof localStorage !== 'undefined') {
                  if (localStorage.getItem('sidebar-left-position') !== null) {
                      var initialPosition = localStorage.getItem('sidebar-left-position'),
                          sidebarLeft = document.querySelector('#sidebar-left .nano-content');

                      sidebarLeft.scrollTop = initialPosition;
                  }
              }
          </script>

      </div>

  </aside>
  <!-- end: sidebar -->