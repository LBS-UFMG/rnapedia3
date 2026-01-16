<?= $this->extend('template') ?>
<?= $this->section('conteudo') ?>

<style>
    /* 1. O WRAPPER CINZA */
    .page-wrapper {
        background-color: #f8f9fa;
        padding: 50px 0;
        width: 100%;
        min-height: 80vh;
        display: flex;
        flex-direction: column;
    }

    /* 2. O PAINEL BRANCO */
    .main-panel {
        background: white;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 40px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
    }

    /* Títulos */
    .tool-title {
        color: #212529;
        font-weight: 700;
        margin-bottom: 5px;
        letter-spacing: -0.5px;
    }

    .tool-desc {
        color: #6c757d;
        font-size: 1.1rem;
        margin-bottom: 25px;
        font-weight: 300;
    }

    /* Info box */
    .info-box {
        background-color: #f8f9fa;
        border: 1px solid #e9ecef;
        padding: 12px 15px;
        font-size: 0.9rem;
        color: #555;
        margin-bottom: 25px;
        border-radius: 4px;
    }

    /* Labels */
    .label-badge {
        background-color: #212529;
        color: white;
        padding: 5px 10px;
        border-radius: 4px;
        font-size: 0.75rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        margin-bottom: 10px;
    }

    /* Inputs */
    .form-control-cocada {
        padding: 0.6rem 1rem;
        border: 1px solid #ced4da;
        border-radius: 4px;
        font-size: 0.95rem;
    }

    .form-control-cocada:focus {
        border-color: #0F2A44;
        box-shadow: 0 0 0 0.2rem rgba(15, 42, 68, 0.15);
    }

    input[type=file]::file-selector-button {
        border: 1px solid #dee2e6;
        background: #f1f3f5;
        padding: 6px 12px;
        border-radius: 3px;
        color: #495057;
        font-weight: 600;
        margin-right: 15px;
        font-size: 0.85rem;
    }

    /* BOTÃO RUN (COR CORRIGIDA) */
    .btn-run {
        background-color: #0F2A44;
        color: white;
        font-weight: 600;
        padding: 12px;
        border-radius: 4px;
        border: none;
        width: 100%;
        font-size: 1.05rem;
        margin-top: 35px; /* Aumentei um pouco a margem já que tiramos as opções */
    }

    .btn-run:hover {
        background-color: #0b1f33;
    }

    /* BOTÕES DE EXEMPLO (COR CORRIGIDA) */
    .example-badge {
        background-color: #0F2A44;
        color: white;
        padding: 4px 10px;
        border-radius: 3px;
        font-size: 0.8rem;
        font-weight: 600;
        margin-right: 8px;
        cursor: pointer;
        transition: background-color 0.2s, opacity 0.2s;
    }

    .example-badge:hover {
        background-color: #0b1f33;
        opacity: 0.95;
    }

    /* Responsividade */
    .divider-col {
        border-right: 1px solid #e9ecef;
    }

    @media (max-width: 992px) {
        .divider-col {
            border-right: none;
            border-bottom: 1px solid #e9ecef;
            margin-bottom: 25px;
            padding-bottom: 25px;
        }
    }
</style>

<div class="page-wrapper">
    <div class="container">
        <div class="row">
            <div class="col-12">

                <div class="mb-4">
                    <h2 class="tool-title h3">Atomic Contact Analysis</h2>
                    <p class="tool-desc">
                        Calculate interatomic contacts for a protein-RNA file using the RNApedia interface.
                    </p>
                </div>

                <div class="main-panel">

                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger small py-2 mb-4">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= $error ?>
                        </div>
                    <?php endif; ?>

                    <form id="analysisForm"
                          action="<?= base_url('tools/analyze') ?>"
                          method="POST"
                          enctype="multipart/form-data">

                        <div class="info-box">
                            <strong>Note:</strong> Select one method below. Either <strong>Upload</strong>
                            a local file (PDB/CIF) OR enter a <strong>PDB ID</strong>.
                        </div>

                        <div class="row">
                            <div class="col-lg-6 divider-col pe-lg-5">
                                <div class="label-badge">
                                    Submit a structure file
                                </div>
                                <input class="form-control form-control-cocada"
                                       type="file"
                                       id="structureFile"
                                       name="structureFile"
                                       accept=".pdb,.cif">
                            </div>

                            <div class="col-lg-6 ps-lg-5">
                                <div class="label-badge">
                                    Type a PDB ID
                                </div>
                                <input type="text"
                                       class="form-control form-control-cocada text-uppercase"
                                       id="pdbId"
                                       name="pdbId"
                                       placeholder="E.G.: 4F3L"
                                       maxlength="4">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-run">
                            Calculate Contacts
                        </button>

                    </form>
                </div>

                <div class="mt-4">
                    <h6 class="fw-bold small text-uppercase text-muted">
                        Try an example:
                    </h6>
                    <div class="d-flex">
                        <span class="example-badge" onclick="fillExample('1A1T')"> 1A1T</span>
                        <span class="example-badge" onclick="fillExample('1AV6')">1AV6</span>
                        <span class="example-badge" onclick="fillExample('1CGM')">1CGM</span>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const fileInput = document.getElementById('structureFile');
    const pdbInput  = document.getElementById('pdbId');

    fileInput.addEventListener('change', function () {
        if (this.value) {
            pdbInput.value = '';
            pdbInput.disabled = true;
            pdbInput.classList.add('bg-light');
        } else {
            pdbInput.disabled = false;
            pdbInput.classList.remove('bg-light');
        }
    });

    pdbInput.addEventListener('input', function () {
        if (this.value) {
            fileInput.value = '';
            fileInput.disabled = true;
        } else {
            fileInput.disabled = false;
        }
    });

    function fillExample(code) {
        pdbInput.disabled = false;
        pdbInput.classList.remove('bg-light');
        fileInput.value = '';
        fileInput.disabled = true;
        pdbInput.value = code;

        document.querySelector('.main-panel')
            .scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
</script>
<?= $this->endSection() ?>