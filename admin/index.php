<?php
// tangkap login
session_start();
if(!isset($_SESSION['admin'])){
  header("location:../");
}
require_once "../config.php";
$db=new Database();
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

    <link rel="canonical" href="https://demo-mit.adminkit.io/" />

    <title>Analytics Dashboard | AdminKit Demo</title>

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
        class="sidebar js-sidebar offcanvas-lg offcanvas-start"
        tabindex="-1"
        aria-label="Sidebar"
      >
        <div class="sidebar-content js-simplebar">
          <a class="sidebar-brand" >
            <img src="../assets/img/role/simpul-admin.png" alt="simpul-icon" height="38">
            <!-- <span class="align-middle">Admin SIMPUL</span> -->
          </a>

          <ul class="sidebar-nav">
            <li class="sidebar-header">MENU UTAMA</li>

            <li class="sidebar-item active">
              <a class="sidebar-link" href="index.html">
                <i class="align-middle" data-lucide="sliders-vertical"></i>
                <span class="align-middle">Analytics</span>
              </a>
            </li>

            <li class="sidebar-item">
              <a class="sidebar-link" href="pages-profile.html">
                <i class="align-middle" data-lucide="user"></i>
                <span class="align-middle">Profile</span>
              </a>
            </li>

            <li class="sidebar-item">
              <a class="sidebar-link" href="pages-invoice.html">
                <i class="align-middle" data-lucide="credit-card"></i>
                <span class="align-middle">Invoice</span>
              </a>
            </li>

            <li class="sidebar-item">
              <a class="sidebar-link" href="pages-sign-in.html">
                <i class="align-middle" data-lucide="log-in"></i>
                <span class="align-middle">Sign In</span>
              </a>
            </li>

            <li class="sidebar-item">
              <a class="sidebar-link" href="pages-sign-up.html">
                <i class="align-middle" data-lucide="user-plus"></i>
                <span class="align-middle">Sign Up</span>
              </a>
            </li>

            <li class="sidebar-item">
              <a class="sidebar-link" href="pages-404.html">
                <i class="align-middle" data-lucide="search-x"></i>
                <span class="align-middle">404 Page</span>
              </a>
            </li>

            <li class="sidebar-item">
              <a class="sidebar-link" href="pages-500.html">
                <i class="align-middle" data-lucide="server-crash"></i>
                <span class="align-middle">500 Page</span>
              </a>
            </li>

            <li class="sidebar-item">
              <a class="sidebar-link" href="pages-pricing.html">
                <i class="align-middle" data-lucide="tag"></i>
                <span class="align-middle">Pricing</span>
              </a>
            </li>

            <li class="sidebar-item">
              <a class="sidebar-link" href="pages-blank.html">
                <i class="align-middle" data-lucide="book"></i>
                <span class="align-middle">Blank</span>
              </a>
            </li>

            <li class="sidebar-header">Tools & Components</li>

            <li class="sidebar-item">
              <a class="sidebar-link" href="ui-alerts.html">
                <i class="align-middle" data-lucide="bell"></i>
                <span class="align-middle">Alerts</span>
              </a>
            </li>

            <li class="sidebar-item">
              <a class="sidebar-link" href="ui-buttons.html">
                <i class="align-middle" data-lucide="square"></i>
                <span class="align-middle">Buttons</span>
              </a>
            </li>

            <li class="sidebar-item">
              <a class="sidebar-link" href="ui-forms.html">
                <i class="align-middle" data-lucide="square-check-big"></i>
                <span class="align-middle">Forms</span>
              </a>
            </li>

            <li class="sidebar-item">
              <a class="sidebar-link" href="ui-cards.html">
                <i class="align-middle" data-lucide="layout-grid"></i>
                <span class="align-middle">Cards</span>
              </a>
            </li>

            <li class="sidebar-item">
              <a class="sidebar-link" href="ui-modals.html">
                <i class="align-middle" data-lucide="app-window"></i>
                <span class="align-middle">Modals</span>
              </a>
            </li>

            <li class="sidebar-item">
              <a class="sidebar-link" href="ui-typography.html">
                <i class="align-middle" data-lucide="text-align-start"></i>
                <span class="align-middle">Typography</span>
              </a>
            </li>

            <li class="sidebar-item">
              <a class="sidebar-link" href="icons-lucide.html">
                <i class="align-middle" data-lucide="coffee"></i>
                <span class="align-middle">Icons</span>
              </a>
            </li>

            <li class="sidebar-item">
              <a class="sidebar-link" href="tables-bootstrap.html">
                <i class="align-middle" data-lucide="list"></i>
                <span class="align-middle">Tables</span>
              </a>
            </li>

            <li class="sidebar-header">Plugins & Addons</li>

            <li class="sidebar-item">
              <a class="sidebar-link" href="charts-chartjs.html">
                <i class="align-middle" data-lucide="chart-no-axes-column"></i>
                <span class="align-middle">Charts</span>
              </a>
            </li>

            <li class="sidebar-item">
              <a class="sidebar-link" href="maps-google.html">
                <i class="align-middle" data-lucide="map"></i>
                <span class="align-middle">Maps</span>
              </a>
            </li>
          </ul>

          <div class="sidebar-cta">
            <div class="sidebar-cta-content">
              <strong class="d-inline-block mb-2">Upgrade to Pro</strong>
              <div class="mb-3 text-sm">
                AdminKit PRO, the premium version, has more components.
              </div>
              <div class="d-grid">
                <a href="upgrade-to-pro.html" class="btn btn-primary"
                  >Upgrade to Pro</a
                >
              </div>
            </div>
          </div>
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
              <li class="nav-item dropdown">
                <a
                  class="nav-icon dropdown-toggle"
                  href="#"
                  id="alertsDropdown"
                  role="button"
                  data-bs-toggle="dropdown"
                  aria-expanded="false"
                >
                  <div class="position-relative">
                    <span class="visually-hidden">Notifications</span>
                    <i class="align-middle" data-lucide="bell"></i>
                    <span class="indicator">4</span>
                  </div>
                </a>
                <div
                  class="dropdown-menu dropdown-menu-lg dropdown-menu-end py-0"
                  aria-labelledby="alertsDropdown"
                >
                  <div class="dropdown-menu-header">4 New Notifications</div>
                  <div class="list-group">
                    <a href="#" class="list-group-item">
                      <div class="row g-0 align-items-center">
                        <div class="col-2">
                          <i class="text-danger" data-lucide="circle-alert"></i>
                        </div>
                        <div class="col-10">
                          <div class="text-dark">Update completed</div>
                          <div class="text-body-secondary small mt-1">
                            Restart server 12 to complete the update.
                          </div>
                          <div class="text-body-secondary small mt-1">
                            30m ago
                          </div>
                        </div>
                      </div>
                    </a>
                    <a href="#" class="list-group-item">
                      <div class="row g-0 align-items-center">
                        <div class="col-2">
                          <i class="text-warning" data-lucide="bell"></i>
                        </div>
                        <div class="col-10">
                          <div class="text-dark">Lorem ipsum</div>
                          <div class="text-body-secondary small mt-1">
                            Aliquam ex eros, imperdiet vulputate hendrerit et.
                          </div>
                          <div class="text-body-secondary small mt-1">
                            2h ago
                          </div>
                        </div>
                      </div>
                    </a>
                    <a href="#" class="list-group-item">
                      <div class="row g-0 align-items-center">
                        <div class="col-2">
                          <i class="text-primary" data-lucide="house"></i>
                        </div>
                        <div class="col-10">
                          <div class="text-dark">Login from 192.186.1.8</div>
                          <div class="text-body-secondary small mt-1">
                            5h ago
                          </div>
                        </div>
                      </div>
                    </a>
                    <a href="#" class="list-group-item">
                      <div class="row g-0 align-items-center">
                        <div class="col-2">
                          <i class="text-success" data-lucide="user-plus"></i>
                        </div>
                        <div class="col-10">
                          <div class="text-dark">New connection</div>
                          <div class="text-body-secondary small mt-1">
                            Christina accepted your request.
                          </div>
                          <div class="text-body-secondary small mt-1">
                            14h ago
                          </div>
                        </div>
                      </div>
                    </a>
                  </div>
                  <div class="dropdown-menu-footer">
                    <a href="#" class="text-body-secondary"
                      >Show all notifications</a
                    >
                  </div>
                </div>
              </li>
              <li class="nav-item dropdown">
                <a
                  class="nav-icon dropdown-toggle"
                  href="#"
                  id="messagesDropdown"
                  role="button"
                  data-bs-toggle="dropdown"
                  aria-expanded="false"
                  aria-label="Messages"
                >
                  <div class="position-relative">
                    <i class="align-middle" data-lucide="message-square"></i>
                  </div>
                </a>
                <div
                  class="dropdown-menu dropdown-menu-lg dropdown-menu-end py-0"
                  aria-labelledby="messagesDropdown"
                >
                  <div class="dropdown-menu-header">
                    <div class="position-relative">4 New Messages</div>
                  </div>
                  <div class="list-group">
                    <a href="#" class="list-group-item">
                      <div class="row g-0 align-items-center">
                        <div class="col-2">
                          <img
                            src="./img/avatars/avatar-5.jpg"
                            class="avatar img-fluid rounded-circle"
                            alt="Vanessa Tucker"
                            width="40"
                            height="40"
                          />
                        </div>
                        <div class="col-10 ps-2">
                          <div class="text-dark">Vanessa Tucker</div>
                          <div class="text-body-secondary small mt-1">
                            Nam pretium turpis et arcu. Duis arcu tortor.
                          </div>
                          <div class="text-body-secondary small mt-1">
                            15m ago
                          </div>
                        </div>
                      </div>
                    </a>
                    <a href="#" class="list-group-item">
                      <div class="row g-0 align-items-center">
                        <div class="col-2">
                          <img
                            src="./img/avatars/avatar-2.jpg"
                            class="avatar img-fluid rounded-circle"
                            alt="William Harris"
                            width="40"
                            height="40"
                          />
                        </div>
                        <div class="col-10 ps-2">
                          <div class="text-dark">William Harris</div>
                          <div class="text-body-secondary small mt-1">
                            Curabitur ligula sapien euismod vitae.
                          </div>
                          <div class="text-body-secondary small mt-1">
                            2h ago
                          </div>
                        </div>
                      </div>
                    </a>
                    <a href="#" class="list-group-item">
                      <div class="row g-0 align-items-center">
                        <div class="col-2">
                          <img
                            src="./img/avatars/avatar-4.jpg"
                            class="avatar img-fluid rounded-circle"
                            alt="Christina Mason"
                            width="40"
                            height="40"
                          />
                        </div>
                        <div class="col-10 ps-2">
                          <div class="text-dark">Christina Mason</div>
                          <div class="text-body-secondary small mt-1">
                            Pellentesque auctor neque nec urna.
                          </div>
                          <div class="text-body-secondary small mt-1">
                            4h ago
                          </div>
                        </div>
                      </div>
                    </a>
                    <a href="#" class="list-group-item">
                      <div class="row g-0 align-items-center">
                        <div class="col-2">
                          <img
                            src="./img/avatars/avatar-3.jpg"
                            class="avatar img-fluid rounded-circle"
                            alt="Sharon Lessman"
                            width="40"
                            height="40"
                          />
                        </div>
                        <div class="col-10 ps-2">
                          <div class="text-dark">Sharon Lessman</div>
                          <div class="text-body-secondary small mt-1">
                            Aenean tellus metus, bibendum sed, posuere ac,
                            mattis non.
                          </div>
                          <div class="text-body-secondary small mt-1">
                            5h ago
                          </div>
                        </div>
                      </div>
                    </a>
                  </div>
                  <div class="dropdown-menu-footer">
                    <a href="#" class="text-body-secondary"
                      >Show all messages</a
                    >
                  </div>
                </div>
              </li>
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
                  class="nav-link dropdown-toggle d-none d-sm-inline-block"
                  href="#"
                  role="button"
                  data-bs-toggle="dropdown"
                  aria-expanded="false"
                >
                  <img
                    src="./img/avatars/avatar.jpg"
                    class="avatar img-fluid rounded me-1"
                    alt="Charles Hall"
                    width="40"
                    height="40"
                  />
                  <span class="text-dark">Charles Hall</span>
                </a>
                <div class="dropdown-menu dropdown-menu-end">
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
                </div>
              </li>
            </ul>
          </div>
        </nav>

        <main class="content reveal-cards">
          <div class="container-fluid p-0">
            <h1 class="h3 mb-3"><strong>Analytics</strong> Dashboard</h1>

            <div class="row">
              <div class="col-xl-6 col-xxl-5 d-flex">
                <div class="w-100">
                  <div class="row">
                    <div class="col-sm-6">
                      <div class="card">
                        <div class="card-body">
                          <div class="row">
                            <div class="col mt-0">
                              <h2 class="card-title">Visitors</h2>
                            </div>

                            <div class="col-auto">
                              <div class="stat text-primary">
                                <i class="align-middle" data-lucide="users"></i>
                              </div>
                            </div>
                          </div>
                          <div class="h1 mt-1 mb-3" data-count-up>48,920</div>
                          <div class="mb-0">
                            <span class="text-success">5.25%</span>
                            <span class="text-body-secondary"
                              >Since last week</span
                            >
                          </div>
                        </div>
                      </div>
                      <div class="card">
                        <div class="card-body">
                          <div class="row">
                            <div class="col mt-0">
                              <h2 class="card-title">Page views</h2>
                            </div>

                            <div class="col-auto">
                              <div class="stat text-primary">
                                <i class="align-middle" data-lucide="eye"></i>
                              </div>
                            </div>
                          </div>
                          <div class="h1 mt-1 mb-3" data-count-up>152,384</div>
                          <div class="mb-0">
                            <span class="text-success">6.65%</span>
                            <span class="text-body-secondary"
                              >Since last week</span
                            >
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="card">
                        <div class="card-body">
                          <div class="row">
                            <div class="col mt-0">
                              <h2 class="card-title">Bounce rate</h2>
                            </div>

                            <div class="col-auto">
                              <div class="stat text-primary">
                                <i
                                  class="align-middle"
                                  data-lucide="log-out"
                                ></i>
                              </div>
                            </div>
                          </div>
                          <div class="h1 mt-1 mb-3" data-count-up>41.2%</div>
                          <div class="mb-0">
                            <span class="text-success">-2.25%</span>
                            <span class="text-body-secondary"
                              >Since last week</span
                            >
                          </div>
                        </div>
                      </div>
                      <div class="card">
                        <div class="card-body">
                          <div class="row">
                            <div class="col mt-0">
                              <h2 class="card-title">Avg. session</h2>
                            </div>

                            <div class="col-auto">
                              <div class="stat text-primary">
                                <i class="align-middle" data-lucide="timer"></i>
                              </div>
                            </div>
                          </div>
                          <div class="h1 mt-1 mb-3" data-count-up>3.7 min</div>
                          <div class="mb-0">
                            <span class="text-danger">-3.65%</span>
                            <span class="text-body-secondary"
                              >Since last week</span
                            >
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-xl-6 col-xxl-7">
                <div class="card flex-fill w-100">
                  <div class="card-header">
                    <h2 class="card-title mb-0">Monthly Visitors</h2>
                  </div>
                  <div class="card-body py-3" aria-busy="true">
                    <div class="chart chart-sm">
                      <div class="skeleton placeholder-glow" aria-hidden="true">
                        <span class="placeholder"></span>
                      </div>
                      <canvas id="chartjs-dashboard-line"></canvas>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-12 col-md-6 col-xxl-3 d-flex order-2 order-xxl-3">
                <div class="card flex-fill w-100">
                  <div class="card-header">
                    <h2 class="card-title mb-0">Browser Usage</h2>
                  </div>
                  <div class="card-body d-flex" aria-busy="true">
                    <div class="align-self-center w-100">
                      <div class="py-3">
                        <div class="chart chart-xs">
                          <div
                            class="skeleton placeholder-glow"
                            aria-hidden="true"
                          >
                            <span class="placeholder"></span>
                          </div>
                          <canvas id="chartjs-dashboard-pie"></canvas>
                        </div>
                      </div>

                      <table class="table mb-0">
                        <tbody>
                          <tr>
                            <td>Chrome</td>
                            <td class="text-end">4306</td>
                          </tr>
                          <tr>
                            <td>Firefox</td>
                            <td class="text-end">3801</td>
                          </tr>
                          <tr>
                            <td>Edge</td>
                            <td class="text-end">1689</td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
              <div
                class="col-12 col-md-12 col-xxl-6 d-flex order-3 order-xxl-2"
              >
                <div class="card flex-fill w-100">
                  <div class="card-header">
                    <h2 class="card-title mb-0">Real-Time Visitors</h2>
                  </div>
                  <div class="card-body px-4" aria-busy="true">
                    <div class="position-relative" style="height: 350px">
                      <div class="skeleton placeholder-glow" aria-hidden="true">
                        <span class="placeholder"></span>
                      </div>
                      <div id="world_map" class="h-100"></div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-12 col-md-6 col-xxl-3 d-flex order-1 order-xxl-1">
                <div class="card flex-fill">
                  <div class="card-header">
                    <h2 class="card-title mb-0">Calendar</h2>
                  </div>
                  <div class="card-body d-flex">
                    <div class="align-self-center w-100">
                      <div id="datetimepicker-dashboard"></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-12 col-lg-8 col-xxl-9 d-flex">
                <div class="card flex-fill">
                  <div class="card-header">
                    <h2 class="card-title mb-0">Top Pages</h2>
                  </div>
                  <table class="table table-hover my-0">
                    <thead>
                      <tr>
                        <th>Page</th>
                        <th class="text-end">Views</th>
                        <th class="text-end d-none d-xl-table-cell">
                          Visitors
                        </th>
                        <th class="text-end d-none d-xl-table-cell">
                          Avg. time
                        </th>
                        <th class="text-end d-none d-md-table-cell">
                          Bounce rate
                        </th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td class="text-break">/</td>
                        <td class="text-end">38,420</td>
                        <td class="text-end d-none d-xl-table-cell">24,310</td>
                        <td class="text-end d-none d-xl-table-cell">1:52</td>
                        <td class="text-end d-none d-md-table-cell">38%</td>
                      </tr>
                      <tr>
                        <td class="text-break">/pricing</td>
                        <td class="text-end">21,980</td>
                        <td class="text-end d-none d-xl-table-cell">15,240</td>
                        <td class="text-end d-none d-xl-table-cell">2:41</td>
                        <td class="text-end d-none d-md-table-cell">29%</td>
                      </tr>
                      <tr>
                        <td class="text-break">/docs/getting-started</td>
                        <td class="text-end">17,560</td>
                        <td class="text-end d-none d-xl-table-cell">9,870</td>
                        <td class="text-end d-none d-xl-table-cell">4:18</td>
                        <td class="text-end d-none d-md-table-cell">22%</td>
                      </tr>
                      <tr>
                        <td class="text-break">
                          /blog/dark-mode-with-bootstrap-5
                        </td>
                        <td class="text-end">12,730</td>
                        <td class="text-end d-none d-xl-table-cell">10,950</td>
                        <td class="text-end d-none d-xl-table-cell">3:36</td>
                        <td class="text-end d-none d-md-table-cell">61%</td>
                      </tr>
                      <tr>
                        <td class="text-break">/features</td>
                        <td class="text-end">9,840</td>
                        <td class="text-end d-none d-xl-table-cell">7,120</td>
                        <td class="text-end d-none d-xl-table-cell">1:47</td>
                        <td class="text-end d-none d-md-table-cell">44%</td>
                      </tr>
                      <tr>
                        <td class="text-break">/docs/components</td>
                        <td class="text-end">8,310</td>
                        <td class="text-end d-none d-xl-table-cell">5,460</td>
                        <td class="text-end d-none d-xl-table-cell">3:05</td>
                        <td class="text-end d-none d-md-table-cell">27%</td>
                      </tr>
                      <tr>
                        <td class="text-break">/blog</td>
                        <td class="text-end">6,920</td>
                        <td class="text-end d-none d-xl-table-cell">5,830</td>
                        <td class="text-end d-none d-xl-table-cell">1:24</td>
                        <td class="text-end d-none d-md-table-cell">52%</td>
                      </tr>
                      <tr>
                        <td class="text-break">/contact</td>
                        <td class="text-end">4,150</td>
                        <td class="text-end d-none d-xl-table-cell">3,690</td>
                        <td class="text-end d-none d-xl-table-cell">0:58</td>
                        <td class="text-end d-none d-md-table-cell">47%</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="col-12 col-lg-4 col-xxl-3 d-flex">
                <div class="card flex-fill w-100">
                  <div class="card-header">
                    <h2 class="card-title mb-0">Traffic Sources</h2>
                  </div>
                  <div class="card-body d-flex w-100" aria-busy="true">
                    <div class="align-self-center chart chart-lg">
                      <div class="skeleton placeholder-glow" aria-hidden="true">
                        <span class="placeholder"></span>
                      </div>
                      <canvas id="chartjs-dashboard-bar"></canvas>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </main>

        <footer class="footer reveal">
          <div class="container-fluid">
            <div class="row text-body-secondary">
              <div class="col-6 text-start">
                <p class="mb-0">
                  <a
                    class="text-body-secondary"
                    href="https://adminkit.io/"
                    target="_blank"
                    ><strong>AdminKit</strong></a
                  >
                  -
                  <a
                    class="text-body-secondary"
                    href="https://adminkit.io/"
                    target="_blank"
                    ><strong>Bootstrap Admin Template</strong></a
                  >
                  &copy; 2026
                </p>
              </div>
              <div class="col-6 text-end">
                <ul class="list-inline">
                  <li class="list-inline-item">
                    <a
                      class="text-body-secondary"
                      href="https://adminkit.io/"
                      target="_blank"
                      >Support</a
                    >
                  </li>
                  <li class="list-inline-item">
                    <a
                      class="text-body-secondary"
                      href="https://adminkit.io/"
                      target="_blank"
                      >Help Center</a
                    >
                  </li>
                  <li class="list-inline-item">
                    <a
                      class="text-body-secondary"
                      href="https://adminkit.io/"
                      target="_blank"
                      >Privacy</a
                    >
                  </li>
                  <li class="list-inline-item">
                    <a
                      class="text-body-secondary"
                      href="https://adminkit.io/"
                      target="_blank"
                      >Terms</a
                    >
                  </li>
                </ul>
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
