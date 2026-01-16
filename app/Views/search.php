<?= $this->extend('template') ?>

<?= $this->section('conteudo') ?>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">

<div class="container py-5">

    <h1 class="text-center mb-4 fw-bold">Explore RNApedia</h1>

    <div class="mx-auto mb-4" style="max-width:900px">
        <div class="input-group input-group-lg shadow-sm">
            <input type="text"
                   id="searchInput"
                   class="form-control"
                   placeholder="Search by PDB ID, RNA / protein sequence, organism…"
                   aria-label="Search">
            
            <button class="btn px-4 text-white" 
                    type="button" 
                    id="btnSearch" 
                    style="background-color: #052c65; border-color: #052c65;">
                <i class="bi bi-search"></i> Search
            </button> 
        </div>
      
    </div>

    <div class="mx-auto mb-4 p-3 border rounded shadow-sm bg-light" style="max-width:900px;">
        <strong class="d-block mb-2 text-secondary">Search in:</strong>
        <div class="row">
            <div class="col-md-4">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input filter" value="rna_sequence" id="f_rna_seq" checked>
                    <label class="form-check-label" for="f_rna_seq">RNA sequence</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input filter" value="protein_sequence" id="f_prot_seq" checked>
                    <label class="form-check-label" for="f_prot_seq">Protein sequence</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input filter" value="pdb_id" id="f_pdb" checked>
                    <label class="form-check-label" for="f_pdb">PDB ID</label>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input filter" value="rna_chain_organism" id="f_rna_org" checked>
                    <label class="form-check-label" for="f_rna_org">RNA organism</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input filter" value="protein_chain_organism" id="f_prot_org" checked>
                    <label class="form-check-label" for="f_prot_org">Protein organism</label>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input filter" value="rna_type" id="f_rna_type" checked>
                    <label class="form-check-label" for="f_rna_type">RNA type</label>
                </div>
            </div>
        </div>
    </div>

    <div id="results-info" class="text-center text-muted mb-3"></div>

    <div id="results" class="mx-auto"></div>

</div>
<?= $this->endSection() ?>


<?= $this->section('scripts') ?>
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<script>
$(function () {

    let dataTableInstance = null; 

    function getFilters() {
        let filters = [];
        $(".filter:checked").each(function () {
            filters.push($(this).val());
        });
        return filters;
    }

    function renderTable(data) {
        if (dataTableInstance) {
            dataTableInstance.destroy();
            $('#results').empty();
        }

        if (!data || data.length === 0) return;

        let html = `
        <div class="table-responsive bg-white p-3 rounded shadow-sm border">
            <table id="rnaTable" class="table table-hover align-middle w-100">
                <thead class="table-light">
                    <tr>
                        <th>RNApedia ID</th>
                        <th>PDB</th>
                        <th>Resolution</th>
                        <th>RNA Type</th>
                        <th>Description</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>`;

        data.forEach(item => {
            let pdb = item.pdb_id || '-';
            
            // CORREÇÃO: Limpa caracteres não numéricos antes de adicionar o Å
            // Evita o bug de "3.08 Å Å"
            let rawRes = item.resolution ? String(item.resolution).replace(/[^0-9.,]/g, '') : '';
            let res = rawRes ? rawRes + ' Å' : '-';
            
            let rtype = item.rna_type || '-';
            let title = item.title || '';
            
            // Cores da resolução
            let resClass = 'bg-secondary';
            let resVal = parseFloat(rawRes.replace(',', '.')); // Garante float correto
            if(resVal > 0 && resVal < 2.5) resClass = 'bg-success';
            else if(resVal >= 2.5 && resVal < 3.5) resClass = 'bg-warning text-dark';

            html += `
            <tr>
                <td class="fw-bold text-primary font-monospace">${item.rpid}</td>
                <td class="font-monospace">${pdb}</td>
                <td><span class="badge ${resClass}">${res}</span></td>
                <td><span class="badge bg-light text-dark border">${rtype}</span></td>
                <td class="text-muted small text-truncate" style="max-width: 350px;" title="${title}">
                    ${title}
                </td>
                <td class="text-end">
                    <a href="<?= base_url() ?>entry/${item.rpid}" class="btn btn-sm btn-outline-primary">
                        View <i class="bi bi-arrow-right"></i>
                    </a>
                </td>
            </tr>`;
        });

        html += `</tbody></table></div>`;
        
        $("#results").html(html);

        dataTableInstance = $('#rnaTable').DataTable({
            "pageLength": 20, // <--- MOSTRANDO 20 ENTRADAS
            "lengthMenu": [20, 50, 100], // Opções para o usuário
            "order": [[ 2, "asc" ]], 
            // Layout: Menu de tamanho (l) em cima, Tabela (t), Paginação (p) embaixo
            "dom": '<"d-flex justify-content-between align-items-center mb-2"l>tp',
            "language": {
                "emptyTable": "No data available in table",
                "lengthMenu": "Show _MENU_ entries"
            }
        });
    }

    function performSearch() {
        const q = $("#searchInput").val().trim();

        if (q.length < 2) {
            if (dataTableInstance) {
                dataTableInstance.destroy();
                $('#results').empty();
            }
            $("#results-info").html("");
            if(q.length > 0) alert("Please enter at least 2 characters.");
            return;
        }

        $("#results-info").html(""); // Limpa mensagem antiga

        $.ajax({
            url: "<?= base_url('search/query') ?>",
            method: "POST", 
            dataType: "json",
            data: {
                q: q,
                filters: getFilters(),
                '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
            },
            // ANTES DE ENVIAR: Efeito de Loading no Botão
            beforeSend: function() {
                let btn = $("#btnSearch");
                btn.data('original-text', btn.html()); // Salva texto original
                // Trava o botão e coloca o Spinner
                btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Searching...');
            },
            // QUANDO TERMINAR: Restaura o botão
            complete: function() {
                let btn = $("#btnSearch");
                btn.prop('disabled', false).html(btn.data('original-text')); 
            },
            success: function(data) {
                const total = data ? data.length : 0;
                
                let msg = total === 0 ? 'No results found' : 
                          `<strong>${total}</strong> result${total > 1 ? 's' : ''} found (showing top 500)`;

                $("#results-info").html(msg);
                
                if (total === 0) {
                    if (dataTableInstance) {
                        dataTableInstance.destroy();
                    }
                    $("#results").html(`<div class="alert alert-warning text-center">No matching records found.</div>`);
                } else {
                    renderTable(data);
                }
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
                $("#results-info").html("");
                $("#results").html(`<div class="alert alert-danger text-center">Error ${xhr.status}: ${xhr.statusText}. <br>Please refresh the page and try again.</div>`);
            }
        });
    }

    $("#searchInput").on("keyup", function (e) {
        if(e.key === 'Enter' || e.keyCode === 13) {
            performSearch();
        }
    });

    // Usa 'off' para evitar cliques duplicados se o script recarregar
    $(document).off('click', '#btnSearch').on('click', '#btnSearch', performSearch);
    $(".filter").on("change", performSearch);

});
</script>
<?= $this->endSection() ?>