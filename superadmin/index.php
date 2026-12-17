<?php
// tangkap login
session_start();
if (!isset($_SESSION['superadmin'])) {
  header("location: ../pages-404.php");
  exit;
}
  require_once "../config.php";
  $db=new Database();

  $email = $_SESSION['email'] ?? '';
  $profilAkun = [
  'nama_anggota' => 'Pengguna',
  'role'         => $_SESSION['role'] ?? 'superadmin',
  'nim'          => '-',
];

if ($email !== '') {
  $safeEmail = addslashes($email);
  $rows = $db->sql("
    SELECT u.nim, u.role, a.nama_anggota
    FROM user u
    LEFT JOIN anggota a ON u.nim = a.nim
    WHERE u.alamat_email = '{$safeEmail}'
    LIMIT 1
  ");

  if (!empty($rows)) {
    $row = $rows[0];
    $profilAkun['nama_anggota'] = !empty($row['nama_anggota']) ? $row['nama_anggota'] : $email;
    $profilAkun['role']         = $row['role'] ?? 'superadmin';
    $profilAkun['nim']          = $row['nim'] ?? '-';
  }
}
// echo "<pre style='background:#fff;color:#000;padding:8px;position:relative;z-index:9999'>";
// var_dump($_SESSION);
// var_dump($email);
// var_dump($rows ?? 'query tidak dijalankan');
// echo "</pre>";

$namaTampil = htmlspecialchars($profilAkun['nama_anggota']);
$roleTampil = htmlspecialchars(ucfirst($profilAkun['role']));
$nimTampil  = htmlspecialchars($profilAkun['nim']);
$inisial    = htmlspecialchars(strtoupper(mb_substr($profilAkun['nama_anggota'], 0, 1)));

// buat pindah"
$halamanAktif = $_GET['page'] ?? 'beranda';
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1, shrink-to-fit=no"
    />
    <meta
      name="description"
      content="Free Bootstrap 5 analytics dashboard demo: visitors, page views, bounce rate, session duration, traffic and browser charts, a live visitors map and top pages."
    />
    <meta name="author" content="AdminKit" />
    <meta
      name="keywords"
      content="adminkit, bootstrap, bootstrap 5, admin, dashboard, template, responsive, css, sass, html, theme, front-end, ui kit, web"
    />

    <link rel="shortcut icon" href="../assets/img/simpul_icon.png" />
    <link rel="icon" href="../assets/img/icon-simpul/simpul_icon.png"/>
    <link rel="canonical" href="https://demo-mit.adminkit.io/" />

    <title>Dashboard SuperAdmin | SIMPUL</title>

    <!-- Color mode before the first paint (src/js/head.js). Vite leaves vite-ignore tags as they are; vite.config.js builds the file. -->
    <script src="../assets/js/head.js"></script>

    <script type="module" crossorigin src="../assets/js/app.js"></script>
    <link rel="stylesheet" crossorigin href="../assets/css/app.css" />
    <link
      rel="preload"
      href="../assets/fonts/inter-latin-400-normal-C38fXH4l.woff2"
      as="font"
      type="font/woff2"
      crossorigin
    />
    <link
      rel="preload"
      href="../assets/fonts/inter-latin-600-normal-LgqL8muc.woff2"
      as="font"
      type="font/woff2"
      crossorigin
    />
  </head>

  <body>
    <div class="wrapper">
      <nav
        id="sidebar"
        class="sidebar js-sidebar offcanvas-lg offcanvas-start "
        tabindex="-1"
        aria-label="Sidebar"
        style="background-color : #1e1b4b;"
      >
        <div class="sidebar-content js-simplebar "
        style="background-color : #1e1b4b;">
          <a class="sidebar-brand" >
            <img src="../assets/img/icon-simpul/simpul-icon-white.png" alt="simpul-icon" height="38">
            <span class="align-middle">SIMPUL</span>
          </a>

          
          <ul class="sidebar-nav" style="background-color : #1e1b4b !important;">
            <!-- nama berdasarkan email -->
             <li class="sidebar-item py-2 px-3" style="background-color : #1e1b4b;">
                <a class="d-flex align-center text-decoration-none gap-2" href="#">
                  <div
                  class="d-flex align-items-center justify-content-center rounded-3 fw-bold text-white flex-shrink-0"
                  style="width : 38px; height:38px;background:linear-gradient(135deg,#4f46ed,#06b6d4); font-size:1rem;">
                <?= $inisial?>
                </div>
                <div class="overflow-hidden">
                  <div class="text-white fw-semibold text-truncate" style="font-size:0.85rem; line-height:1.25">
                    <?= $namaTampil ?>
                  </div>
                  <div class="text-light opacity-75 text-truncate" style="font-size: 0.75rem; line-height: 1.25;">
                    <?= $roleTampil ?> (<?= $nimTampil ?>)
                  </div>
</div>
                </a>
              </li>
            <li class="sidebar-header">Utama</li>

            <li class="sidebar-item <?= ($halamanAktif == 'beranda')?'active' : ''?> ">
              <a class="sidebar-link" href="./?page=beranda" style="background-color : #1e1b4b !important; color: #ffffff !important;">
                <i class="align-middle" data-lucide="house" style="color: #ffffff;"></i>
                <span class="align-middle">Dashboard</span>
              </a>
            </li>

            <li class="sidebar-header">Manajemen dan Riwayat</li>

            <li class="sidebar-item <?= ($halamanAktif == 'inventaris')?'active' : ''?> ">
              <a class="sidebar-link" href="./?page=inventaris"style="background-color : #1e1b4b !important; color: #ffffff !important;">
                <i class="align-middle" data-lucide="list" style="color: #ffffff;"></i>
                <span class="align-middle">Inventaris</span>
              </a>
            </li>

            <li class="sidebar-item <?= ($halamanAktif == 'kunci')?'active' : ''?> " >
              <a class="sidebar-link" href="./?page=kunci"style="background-color : #1e1b4b !important; color: #ffffff !important;">
                <i class="align-middle" data-lucide="credit-card" style="color: #ffffff;"></i>
                <span class="align-middle">Kunci Sekre</span>
              </a>
            </li>

            <li class="sidebar-item <?= ($halamanAktif == 'piket')?'active' : ''?> " >
              <a class="sidebar-link" href="./?page=piket"style="background-color : #1e1b4b !important; color: #ffffff !important;">
                <i class="align-middle" data-lucide="calendar"style="color: #ffffff;"></i>
                <span class="align-middle">Jadwal Piket</span>
              </a>
            </li>

            <li class="sidebar-header">Akun</li>

            <li class="sidebar-item <?= ($halamanAktif == 'ganti_sandi')?'active' : ''?>" >
              <a class="sidebar-link" href="./?page=ganti_sandi"style="background-color : #1e1b4b !important; color: #ffffff !important;">
                <i class="align-middle" data-lucide="settings"style="color: #ffffff;"></i>
                <span class="align-middle">Ganti sandi</span>
              </a>
            </li>
            

            <li class="sidebar-header">Logout</li>
            <li class="sidebar-item" style="background-color : #1e1b4b;">
              <a class="sidebar-link" href="../logout.php"style="background-color : #1e1b4b !important; color: #ffffff !important;">
                <i class="align-middle" data-lucide="log-out" style="color: #ffffff;"></i>
                <span class="align-middle">Keluar</span>
              </a>
            </li>
            
          </ul> <!-- end list menu --->
        </div>
      </nav>

      <div class="main">
        <nav
          class="navbar navbar-expand navbar-light navbar-bg"
          aria-label="Top bar"
        >
          <button
            type="button"
            class="sidebar-toggle js-sidebar-toggle"
            aria-controls="sidebar"
            aria-expanded="true"
            aria-label="Collapse sidebar"
          >
            <i class="hamburger align-self-center"></i>
          </button>

          <div class="navbar-collapse collapse">
            <ul class="navbar-nav navbar-align">
              <!-- notofikasi -->
              
              <!-- end fitur notifikasi -->
              
              <!-- fitur ubah cahaya -->
              <li class="nav-item dropdown">
                <a
                  class="nav-icon dropdown-toggle"
                  href="#"
                  id="colorModeDropdown"
                  role="button"
                  data-bs-toggle="dropdown"
                  aria-expanded="false"
                  aria-label="Color mode"
                  data-color-mode-toggle
                >
                  <span data-color-mode-icon="light" hidden
                    ><i class="align-middle" data-lucide="sun"></i
                  ></span>
                  <span data-color-mode-icon="dark" hidden
                    ><i class="align-middle" data-lucide="moon"></i
                  ></span>
                  <span data-color-mode-icon="auto"
                    ><i class="align-middle" data-lucide="sun-moon"></i
                  ></span>
                </a>
                <ul
                  class="dropdown-menu dropdown-menu-end"
                  aria-labelledby="colorModeDropdown"
                >
                  <li>
                    <button
                      type="button"
                      class="dropdown-item"
                      data-color-mode-value="light"
                      aria-pressed="false"
                    >
                      <i class="align-middle me-1" data-lucide="sun"></i> Light
                    </button>
                  </li>
                  <li>
                    <button
                      type="button"
                      class="dropdown-item"
                      data-color-mode-value="dark"
                      aria-pressed="false"
                    >
                      <i class="align-middle me-1" data-lucide="moon"></i> Dark
                    </button>
                  </li>
                  <li>
                    <button
                      type="button"
                      class="dropdown-item"
                      data-color-mode-value="auto"
                      aria-pressed="false"
                    >
                      <i class="align-middle me-1" data-lucide="sun-moon"></i>
                      Auto
                    </button>
                  </li>
                </ul>
              </li>
              <!-- akhir fitur ubah cahaya -->
              <li class="nav-item dropdown">
                <a
                  class="nav-icon dropdown-toggle d-inline-block d-sm-none"
                  href="#"
                  role="button"
                  data-bs-toggle="dropdown"
                  aria-expanded="false"
                  aria-label="Account"
                >
                  <i class="align-middle" data-lucide="settings"></i>
                </a>

                <a
                  class="nav-link d-none d-sm-inline-block"
                  aria-expanded="false"
                >
                  <!-- <img
                    src="./img/avatars/avatar.jpg"
                    class="avatar img-fluid rounded me-1"
                    alt="Charles Hall"
                    width="40"
                    height="40"
                  > -->
                  
                  
                  <span class="text-dark"><?= htmlspecialchars($email)?></span>
                
                </a> 
                <!-- <div class="dropdown-menu dropdown-menu-end">
                  <a class="dropdown-item" href="pages-profile.html"
                    ><i class="align-middle me-1" data-lucide="user"></i>
                    Profile</a
                  >
                  <a class="dropdown-item" href="#"
                    ><i class="align-middle me-1" data-lucide="chart-pie"></i>
                    Analytics</a
                  >
                  <div class="dropdown-divider"></div>
                  <a class="dropdown-item" href="index.html"
                    ><i class="align-middle me-1" data-lucide="settings"></i>
                    Settings & Privacy</a
                  >
                  <a class="dropdown-item" href="#"
                    ><i
                      class="align-middle me-1"
                      data-lucide="circle-question-mark"
                    ></i>
                    Help Center</a
                  >
                  <div class="dropdown-divider"></div>
                  <a class="dropdown-item" href="#">Log out</a>
                </div> -->
              </li>
            </ul>
          </div>
        </nav>
      <?php
        require_once 'route.php';
        ?>
        <footer class="footer reveal">
          <div class="container-fluid">
            <div class="row text-body-secondary">
              <div class="col-6 text-start">
                <p class="mb-0">
                  <a
                    class="text-body-secondary"
                    href="https://adminkit.io/"
                    target="_blank"
                    ><strong>SIMPUL</strong></a
                  >
                  -
                  <a
                    class="text-body-secondary"
                    href="https://adminkit.io/"
                    target="_blank"
                    ><strong>Sistem Penglolaan Sekretariat HMPS Informatika</strong></a
                  >
                  &copy; 2026
                </p>
              </div>
              
            </div>
          </div>
        </footer>
      </div>
    </div>

    <script>
      document.addEventListener("DOMContentLoaded", function () {
        var ctx = document
          .getElementById("chartjs-dashboard-line")
          .getContext("2d");
        // Line chart
        adminkit.chartjs("#chartjs-dashboard-line", function (theme) {
          var gradient = ctx.createLinearGradient(0, 0, 0, 225);
          if (theme.id === "light") {
            gradient.addColorStop(0, "rgba(215, 227, 244, 1)");
            gradient.addColorStop(1, "rgba(215, 227, 244, 0)");
          } else {
            gradient.addColorStop(0, "rgba(51, 66, 84, 1)");
            gradient.addColorStop(1, "rgba(51, 66, 84, 0)");
          }
          return {
            type: "line",
            data: {
              labels: [
                "Jan",
                "Feb",
                "Mar",
                "Apr",
                "May",
                "Jun",
                "Jul",
                "Aug",
                "Sep",
                "Oct",
                "Nov",
                "Dec",
              ],
              datasets: [
                {
                  label: "Visitors",
                  fill: true,
                  backgroundColor: gradient,
                  borderColor: theme.primary,
                  data: [
                    168400, 159200, 176900, 181300, 174800, 189600, 201200,
                    196500, 212800, 228400, 219700, 236100,
                  ],
                },
              ],
            },
            options: {
              maintainAspectRatio: false,
              plugins: {
                legend: {
                  display: false,
                },
                tooltip: {
                  intersect: false,
                },
                filler: {
                  propagate: false,
                },
              },
              scales: {
                x: {
                  grid: {
                    color: "transparent",
                  },
                  border: {
                    display: false,
                  },
                },
                y: {
                  ticks: {
                    stepSize: 20000,
                  },
                  grid: {
                    color: "transparent",
                  },
                },
              },
            },
          };
        });
      });
    </script>
    <script>
      document.addEventListener("DOMContentLoaded", function () {
        // Pie chart
        adminkit.chartjs("#chartjs-dashboard-pie", function (theme) {
          return {
            type: "pie",
            data: {
              labels: ["Chrome", "Firefox", "Edge"],
              datasets: [
                {
                  data: [4306, 3801, 1689],
                  backgroundColor: [theme.primary, theme.warning, theme.danger],
                  borderWidth: 5,
                },
              ],
            },
            options: {
              maintainAspectRatio: false,
              cutout: "75%",
              plugins: {
                legend: {
                  display: false,
                },
              },
            },
          };
        });
      });
    </script>
    <script>
      document.addEventListener("DOMContentLoaded", function () {
        var markers = [
          {
            coords: [31.230391, 121.473701],
            name: "Shanghai",
          },
          {
            coords: [28.70406, 77.102493],
            name: "Delhi",
          },
          {
            coords: [6.524379, 3.379206],
            name: "Lagos",
          },
          {
            coords: [35.689487, 139.691711],
            name: "Tokyo",
          },
          {
            coords: [23.12911, 113.264381],
            name: "Guangzhou",
          },
          {
            coords: [40.7127837, -74.0059413],
            name: "New York",
          },
          {
            coords: [34.052235, -118.243683],
            name: "Los Angeles",
          },
          {
            coords: [41.878113, -87.629799],
            name: "Chicago",
          },
          {
            coords: [51.507351, -0.127758],
            name: "London",
          },
          {
            coords: [40.416775, -3.70379],
            name: "Madrid ",
          },
        ];
        var map = adminkit.vectorMap(function (theme) {
          return {
            map: "world",
            selector: "#world_map",
            zoomButtons: true,
            markers: markers,
            markerStyle: {
              initial: {
                r: 9,
                stroke: theme.white,
                strokeWidth: 7,
                stokeOpacity: 0.4,
                fill: theme.primary,
              },
              hover: {
                fill: theme.primary,
                stroke: theme.primary,
              },
            },
            regionStyle: {
              initial: {
                fill: theme["gray-300"],
              },
            },
            zoomOnScroll: false,
          };
        });
        window.addEventListener("resize", () => {
          map.updateSize();
        });
      });
    </script>
    <script>
      document.addEventListener("DOMContentLoaded", function () {
        var date = new Date(Date.now() - 5 * 24 * 60 * 60 * 1000);
        new VanillaCalendar.Calendar("#datetimepicker-dashboard", {
          selectedDates: [date],
          enableJumpToSelectedDate: true,
          firstWeekday: 0,
          selectedTheme: "system",
          themeAttrDetect: "html[data-bs-theme]",
        }).init();
      });
    </script>
    <script>
      document.addEventListener("DOMContentLoaded", function () {
        // Bar chart
        adminkit.chartjs("#chartjs-dashboard-bar", function (theme) {
          return {
            type: "bar",
            data: {
              labels: ["Organic", "Direct", "Referral", "Social", "Email"],
              datasets: [
                {
                  label: "Sessions",
                  backgroundColor: theme.primary,
                  borderColor: theme.primary,
                  hoverBackgroundColor: theme.primary,
                  hoverBorderColor: theme.primary,
                  data: [26480, 14120, 9310, 7560, 3840],
                  barPercentage: 0.75,
                  categoryPercentage: 0.5,
                },
              ],
            },
            options: {
              maintainAspectRatio: false,
              plugins: {
                legend: {
                  display: false,
                },
              },
              scales: {
                y: {
                  grid: {
                    display: false,
                  },
                  border: {
                    display: false,
                  },
                  stacked: false,
                  ticks: {
                    stepSize: 10000,
                  },
                },
                x: {
                  stacked: false,
                  grid: {
                    color: "transparent",
                  },
                  border: {
                    display: false,
                  },
                },
              },
            },
          };
        });
      });
    </script>
  </body>
</html>
