<head>

    <title>RNApedia</title>



    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">



    <link rel="shortcut icon" href="<?= base_url('img/favicon3.png') ?>" type="image/x-icon">



    <!-- Bootstrap -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.4/font/bootstrap-icons.css">



    <link rel="stylesheet" href="<?php echo base_url('DataTables/datatables.min.css'); ?>">

    <link rel="stylesheet" href="//cdn.datatables.net/2.0.8/css/dataTables.dataTables.min.css">



    <link rel="stylesheet" href="<?= base_url('css/estilo.css') ?>">


</head>

<body>


    <nav class="py-2 bg-body-tertiary border-bottom menu link-light">

        <div class="container d-flex flex-wrap">

            <ul class="nav me-auto">

                <li class="nav-item"><a href="<?= base_url() ?>" class="nav-link link-body-emphasis px-2 active"
                        aria-current="page">Home</a></li>

                <li class="nav-item"><a href="#" data-bs-toggle="modal" data-bs-target="#about"
                        class="nav-link link-body-emphasis px-2">About</a></li>

                <li class="nav-item"><a href="<?= base_url('documentation') ?>"
                        class="nav-link link-body-emphasis px-2">Documentation</a></li>

                <li class="nav-item"><a href="<?= base_url('download') ?>"
                        class="nav-link link-body-emphasis px-2">Download</a></li>

                <li class="nav-item"><a href="<?= base_url('explore') ?>"
                        class="nav-link link-body-emphasis px-2">Explore</a></li>


                <li class="nav-item"> <a href="<?= base_url('search') ?>" class="nav-link link-body-emphasis px-2">

                        Advanced Search

                    </a>

                </li>

                <li class="nav-item border-start ms-2 ps-2">



                    <a href="<?= base_url('tools') ?>" class="nav-link link-primary fw-bold px-2">



                        <i class="bi bi-box-seam-fill"></i> Contact Analysis Tool



                    </a>



                </li>

            </ul>

            <ul class="nav">

                <!-- <li class="nav-item"><a href="<?= base_url('blast') ?>"

class="nav-link link-body-emphasis px-2">BLAST</a></li> -->

            </ul>

        </div>

    </nav>

    <header class="py-3 mb-4 border-bottom">

        <div class="container d-flex flex-wrap justify-content-center">

            <a href="<?= base_url() ?>"
                class="d-flex align-items-center mb-3 mb-lg-0 me-lg-auto link-body-emphasis text-decoration-none">

                <img src="<?= base_url('/img/logo.svg') ?>" width="300px">

            </a>

            <form class="col-12 col-lg-3 mb-3 mb-lg-0" role="search">

                <input type="search" class="form-control form-control-sm mt-2" style="

font-size: 0.62rem;

padding: 0.35rem 0.6rem;

height: 32px;

" placeholder="Search PDB or RNApedia ID (e.g. 1ABC, 1ABC_A_B)" aria-label="Search" onkeydown="redirectToURL(event)"
                    id="urlInput">

            </form>





    </header>



    <!-- PARTE DINÂMICA -->

    <main class="container-fluid">

        <?= $this->renderSection('conteudo') ?>

    </main>

    <!-- / FIM PARTE DINÂMICA -->



    <footer>

        <div class="container-fluid">

            <div class="row">

                <div class="col ps-5">

                    <img src="<?= base_url('/img/logo2.svg') ?>" width="200px">

                    <p class="bege small pt-3 col-9">RNApedia is an innovative database designed to store and manage
                        three-dimensional (3D) structures of protein-RNA complexes. RNApedia offer a comprehensive
                        platform for researchers to access, share, and analyze 3D structural data, facilitating
                        advancements in molecular biology, bioinformatics, and related fields.</p>

                    <p class="small text-white" style="font-size: 0.7em;">©<?= date('Y') ?> RNApedia v.2.5.308 |
                        Laboratory of Bioinformatics and Systems (UFMG)</p>

                </div>



                <div class="col">

                    <div class="row pt-5">

                        <div class="col"><img src="<?= base_url('/img/lbs.svg') ?>" width="220px"></div>

                        <div class="col"><img src="<?= base_url('/img/dcc_w.svg') ?>" width="170px"></div>

                        <div class="col"><img src="<?= base_url('/img/ufmg_w.svg') ?>" width="200px"></div>

                    </div>

                </div>

            </div>

        </div>

    </footer>



    <!-- MODAL: SOBRE -->

    <div class="modal fade" tabindex="-1" id="about" role="dialog">

        <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">

            <div class="modal-content">

                <div class="modal-header bg-light">

                    <div class="text-center">

                        <img width="150" class="me-3" src="<?php echo base_url('/img/logo.svg'); ?>">

                    </div>

                    <button type="button" class="btn" data-bs-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>

                </div>

                <div class="modal-body small">

                    <div class="row">

                        <p class="text-muted">

                            RNApedia is an innovative database designed to store and manage three-dimensional (3D)
                            structures of protein-RNA complexes. RNApedia offer a comprehensive platform for researchers
                            to access, share, and analyze 3D structural data, facilitating advancements in molecular
                            biology, bioinformatics, and related fields.

                        </p>

                    </div>

                    <div class="row text-secondary">

                        <div class="col-md-6">



                            <strong> Created by:</strong>

                            Luana Bastos / Raquel C. de Melo-Minardi



                            <strong> Backend/frontend:</strong>

                            Diego Mariano / Luana Bastos

                        </div>

                    </div>

                </div>

                <div class="modal-footer">

                    <img height="50" class="me-3" src="<?php echo base_url('/img/dcc_b.svg'); ?>">

                    <img height="50" class="me-3" src="<?php echo base_url('/img/ufmg_b.svg'); ?>">

                    <button type="button" class="btn btn-blue py-3 px-5" data-bs-dismiss="modal">

                        Close

                    </button>





                </div>

            </div>

            <!-- /.modal-content -->

        </div>

        <!-- /.modal-dialog -->

    </div>

    <!-- /.modal SOBRE -->



    <!-- Bootstrap JavaScript -->

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.7/dist/umd/popper.min.js"
        integrity="sha384-zYPOMqeu1DAVkHiLqWBUTcbYfZ8osu1Nd6Z89ify25QV9guujx43ITvfi12/QExE"
        crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.min.js"
        integrity="sha384-Y4oOpwW3duJdCWv5ly8SCFYWqFDsfob/3GkgExXKV4idmbt98QcxXYs9UoXAB7BZ"
        crossorigin="anonymous"></script>



    <script src="https://code.jquery.com/jquery-3.6.1.min.js"></script>



    <script src="<?php echo base_url('DataTables/datatables.min.js'); ?>"></script>

    <script src="//cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>



    <script src="<?php echo base_url('js/3dmol.js'); ?>"></script>





    <script>

        function redirectToURL(event) {



            if (event.key !== "Enter") return;

            event.preventDefault();



            const input = document.getElementById("urlInput");

            if (!input) return;



            const value = input.value.trim();

            if (!value) return;



            // PDB ID: 4 caracteres (1ABC)

            const pdbPattern = /^[A-Za-z0-9]{4}$/;



            // RNApedia ID: 1ABC_A_B (flexível)

            const rnapediaPattern = /^[A-Za-z0-9]{4}_[A-Za-z0-9]+_[A-Za-z0-9]+$/;



            if (pdbPattern.test(value) || rnapediaPattern.test(value)) {

                window.location.href = "<?= base_url('entry') ?>/" + value;

            } else {

                // qualquer outra coisa → Advanced Search

                window.location.href = "<?= base_url('search') ?>?q=" + encodeURIComponent(value);

            }

        }

    </script>



    <?= $this->renderSection('scripts') ?>

</body>

</html>
<!doctype html>