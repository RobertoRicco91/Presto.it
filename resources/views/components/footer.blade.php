<!-- Footer -->
<footer class="text-center text-lg-start bg-darkC text-light ">
    <!-- Section: Social media -->

    <!-- Section: Social media -->

    <!-- Section: Links  -->
    <section class="p-4">
        <div class="container text-center text-md-start mt-5">
            <!-- Grid row -->
            <div class="row mt-3">
                <!-- Grid column -->
                <div class="col-md-3 col-lg-4 col-xl-3 mx-auto mb-4 d-flex justify-content-center align-items-center">
                    <!-- Content -->
                    <div>
                        <h6 class="text-uppercase fw-bold mb-4">
                            Lavora con noi
                        </h6>
                        <a href="{{route('become.revisor')}}" class="btnSearch ">Clicca qui</a>
                    </div>
                </div>

                <!-- Grid column -->
                {{-- <div class="col-md-2 col-lg-2 col-xl-2 mx-auto mb-4">
                    <button id="darkMode" class="btnDarkMode">
                        <i class="bi bi-moon-fill fs-4" id="moon"></i>
                    </button>
                </div> --}}
                <!-- Grid column -->
                <div class="col-md-3 col-lg-2 col-xl-2 mx-auto mb-4">
                    <!-- Links -->
                    <h6 class="text-uppercase fw-bold mb-4">
                        Useful links
                    </h6>
                    <p>
                        <a href="#!" class="text-reset">Pricing</a>
                    </p>
                    <p>
                        <a href="#!" class="text-reset">Settings</a>
                    </p>
                    <p>
                        <a href="#!" class="text-reset">Orders</a>
                    </p>
                    <p>
                        <a href="#!" class="text-reset">Help</a>
                    </p>
                </div>
                <!-- Grid column -->
                <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mb-md-0 mb-4">
                    <!-- Links -->
                    <h6 class="text-uppercase fw-bold mb-4">Contact</h6>
                    <p><i class="fas fa-home me-3"></i> Italia, IT </p>
                    <p>
                        <i class="fas fa-envelope me-3"></i>
                        info@example.com
                    </p>
                    <p><i class="fas fa-phone me-3"></i> + 01 234 567 88</p>
                </div>
                <!-- Grid column -->
            </div>
            <!-- Grid row -->
        </div>
        {{-- seleziona lingua per schermi piccoli --}}
        <div class="row align-items-center justify-content-between">
          <div class="col-3 col-md-6 d-flex justify-content-start">
            <div class="dropdown containerLangCell">
                <i class="bi  bi-globe dropdown fs-4 btnLangS" data-bs-toggle="dropdown" aria-expanded="false"></i>
                  <ul class="dropdown-menu text-center ">
                    <li>Seleziona lingua:</li>
                    <li><x-_locale lang="it" /></li>
                    <li> <x-_locale lang="en" /></li>
                    <li><x-_locale lang="de" /></li>
                   </ul>
            </div>
          </div>
           <div class="col-3 col-md-6 d-flex justify-content-end">
              <button id="darkMode" class="btnDarkMode">
                <i class="bi bi-moon-fill fs-4" id="moon"></i>
              </button>
           </div>
        </div>
    </section>
    <!-- Copyright -->
    <div class="text-center p-4" style="background-color: rgba(0, 0, 0, 0.05);">
        © 2025 Copyright:
        <a class="text-reset fw-bold" href="{{route('homepage')}}">Presto.it</a>
    </div>
    <!-- Copyright -->
</footer>
<!-- Footer -->
