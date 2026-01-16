<?= $this->extend('template') ?>

<?= $this->section('conteudo') ?>
<!-- Conteúdo personalizado -->
<div class="container py-5">

    <h1 class="pb-5 text-dark">Explore</h1>

    <div id="explore">
        <div class="container">
            <table id="table_explore" class="table table-striped table-hover" style="width:100%;">
                <thead>
                    <tr class="tableheader">
                        <th class="dt-center">RpID</th>
                        <th class="dt-center">Resolution</th>
                        <th class="dt-center">Title</th>
                        <th class="dt-center">RNA size</th>
                        <th class="dt-center">Protein size</th>
                        <th class="dt-center">RNA Type</th>
                        <th class="dt-center">Contacts</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

</div>
<!-- / FIM Conteúdo personalizado -->
<?= $this->endSection() ?>


<?= $this->section('scripts') ?>
<script>
$(() => {

    const lerDados = (arquivo) => {
        $.ajax({
            url: arquivo,
            dataType: "text",
            success: (dados) => {
                const dados_formatados = formatarTabela(dados);
                plotar(dados_formatados);
            }
        });
    };

    // formatar tabela
    const formatarTabela = (dados) => {

        let dados_tabelados = [];

        // separa linhas
        let linhas = dados.split("\n");

        // remove cabeçalho
        linhas.shift();

        for (let linha of linhas) {

            linha = linha.replace("\r", "").trim();
            if (!linha) continue;

            let celulas = linha.split("\t");

            /*
                ORDEM ESPERADA NO TSV:
                0 RpID
                1 Resolution
                2 Title
                3 RNA size
                4 Protein size
                5 RNA Type
                6 Contacts 
            */

            let rpid = `<strong>
                <a href="<?= base_url() ?>entry/${celulas[0]}">${celulas[0]}</a>
            </strong>`;

            dados_tabelados.push([
                rpid,        // RpID
                celulas[1],  // Resolution
                celulas[2],  // Title
                celulas[3],  // RNA size
                celulas[4],  // Protein size
                celulas[5],   // RNA Type
                celulas[6]     // Contacts 
            ]);
        }

        return dados_tabelados;
    };

    // plotar tabela
    const plotar = (dados) => {

        $.fn.dataTable.ext.errMode = 'none';

        $("#table_explore").DataTable({
            destroy: true,
            data: dados,
            pageLength: 25,
            order: [[0, 'asc']],
            columnDefs: [
                { className: "dt-center", targets: "_all" }
            ]
        });
    };

    // arquivo TSV
    lerDados("<?= base_url('data/summary_table.tsv') ?>");

});
</script>
<?= $this->endSection() ?>
