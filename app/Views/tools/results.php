<?= $this->extend('template') ?>

<?= $this->section('conteudo') ?>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
<style>
    :root { --rna-dark: #002855; --rna-light: #e6f0ff; --box-height: 600px; }
    body { background-color: #f8f9fa; }
    .results-header { background: white; border-bottom: 1px solid #ddd; padding: 15px 25px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
    .file-tag { background: var(--rna-dark); color: white; padding: 4px 10px; border-radius: 4px; font-weight: bold; font-size: 0.9rem; margin-left: 10px; }
    .main-layout { display: grid; grid-template-columns: 45% 53%; gap: 2%; align-items: stretch; }
    @media (max-width: 1100px) { .main-layout { grid-template-columns: 1fr; } }
    .panel-box { background: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); border: 1px solid #dee2e6; display: flex; flex-direction: column; height: 100%; }
    .panel-header { background: #f8f9fa; padding: 10px 15px; border-bottom: 1px solid #eee; font-weight: 600; font-size: 0.9rem; flex-shrink: 0; display: flex; justify-content: space-between; align-items: center;}
    .filter-area { padding: 10px; border-bottom: 1px solid #eee; display: flex; flex-wrap: wrap; gap: 5px; flex-shrink: 0; }
    .btn-filter { border: 1px solid var(--rna-dark); background: white; color: var(--rna-dark); font-size: 0.75rem; padding: 4px 10px; border-radius: 4px; font-weight: 600; transition: 0.2s; }
    .btn-filter:hover { background: var(--rna-light); }
    .btn-filter.active { background: var(--rna-dark); color: white; }
    .badge-cnt { background: rgba(0,0,0,0.15); padding: 0 5px; border-radius: 3px; margin-left: 5px; font-size: 0.7rem; color: inherit; }
    .btn-filter.active .badge-cnt { background: rgba(255,255,255,0.2); color: white; }
    .table-scroll-container { height: var(--box-height); overflow-y: auto; position: relative; }
    #contactsTable { font-size: 0.8rem; width: 100% !important; margin-bottom: 0; }
    #contactsTable th { background: #f1f3f5; position: sticky; top: 0; z-index: 10; color: #444; padding: 8px; box-shadow: 0 1px 2px rgba(0,0,0,0.1); }
    tr.active-row { background-color: #e3f2fd !important; border-left: 4px solid var(--rna-dark); }
    .btn-eye { border: none; background: transparent; color: var(--rna-dark); transition: 0.2s; padding: 0; font-size: 1.1rem; }
    .btn-eye:hover { color: #0d6efd; transform: scale(1.1); }
    .badge-type { color: white; padding: 3px 6px; border-radius: 3px; font-size: 0.65rem; font-weight: bold; width: 35px; display: inline-block; text-align: center; }
    .viewer-container { height: var(--box-height); width: 100%; position: relative; background: #fff; }
    .viewer-toolbar { padding: 8px 15px; background: #fff; border-bottom: 1px solid #eee; display: flex; flex-wrap: wrap; gap: 15px; align-items: center; justify-content: space-between; flex-shrink: 0; }
    .tool-group { display: flex; align-items: center; gap: 6px; }
    .btn-tool { padding: 4px 8px; font-size: 0.8rem; background: #fff; border: 1px solid #ccc; border-radius: 4px; color: #333; }
    .btn-tool.active { background: var(--rna-dark); color: white; border-color: var(--rna-dark); }
    .legend-strip { background: #fff; border: 1px solid #e0e0e0; border-radius: 6px; padding: 10px 15px; margin-bottom: 15px; display: flex; flex-wrap: wrap; gap: 15px; align-items: center; justify-content: center; }
    .legend-item { font-size: 0.85rem; color: #555; display: flex; align-items: center; gap: 6px; cursor: help; }
    .legend-box { width: 12px; height: 12px; border-radius: 2px; }
</style>

<?php 
    // DADOS PHP E LÓGICA DE CORES
    $typeInfo = [
        'SB' => ['name' => 'Salt Bridge', 'color' => '#9467bd'],
        'HY' => ['name' => 'Hydrophobic', 'color' => '#ff7f0e'],
        'HB' => ['name' => 'Hydrogen Bond', 'color' => '#1f77b4'],
        'RE' => ['name' => 'Repulsive', 'color' => '#2ca02c'],
        'AT' => ['name' => 'Attractive', 'color' => '#d62728'],
        'DS' => ['name' => 'Disulfide Bond', 'color' => '#e377c2']
    ];
    
    $counts = array_fill_keys(array_keys($typeInfo), 0);
    $jsColors = [];
    foreach($typeInfo as $k => $v) { $jsColors[$k] = $v['color']; }

    // Pré-processamento dos tipos (Correção HY vs HB)
    foreach($interactions as &$i) {
        $t = strtolower($i['type']);
        if(strpos($t,'salt')!==false) { $i['code']='SB'; $counts['SB']++; }
        elseif(strpos($t,'hydrogen')!==false) { $i['code']='HB'; $counts['HB']++; }
        elseif(strpos($t,'hydrophobic')!==false) { $i['code']='HY'; $counts['HY']++; }
        elseif(strpos($t,'repulsive')!==false) { $i['code']='RE'; $counts['RE']++; }
        elseif(strpos($t,'attractive')!==false) { $i['code']='AT'; $counts['AT']++; }
        elseif(strpos($t,'disulfide')!==false) { $i['code']='DS'; $counts['DS']++; }
        else { $i['code']='OT'; }
    }
    unset($i);
    $total = count($interactions);
?>

<div class="results-header">
    <div><h4 class="mb-0 fw-bold" style="color: #333;">Analysis Results <span class="file-tag"><?= esc($pdb_filename) ?></span></h4></div>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#mapModal"><i class="bi bi-grid-3x3 me-1"></i> Contact Map</button>
        <button id="btn-main-download" class="btn btn-rna-action btn-sm" type="button"><i class="bi bi-download me-1"></i> Download CSV</button>
    </div>
</div>

<div class="container-fluid px-4">
    <div class="legend-strip shadow-sm">
        <span class="fw-bold me-2 small text-uppercase">Legend:</span>
        <?php foreach($typeInfo as $code => $info): ?>
            <div class="legend-item"><span class="legend-box" style="background:<?= $info['color'] ?>"></span> <strong><?= $code ?></strong> = <?= $info['name'] ?></div>
        <?php endforeach; ?>
    </div>

    <div class="main-layout">
        <div class="panel-box">
            <div class="panel-header">
                <div><i class="bi bi-list-ul me-2"></i>Interaction List <span class="badge bg-secondary ms-2"><?= $total ?></span></div>
                <button class="btn btn-sm btn-outline-dark py-0" style="font-size: 0.75rem;" onclick="forceDownloadCSV()"><i class="bi bi-file-earmark-arrow-down"></i> CSV</button>
            </div>
            <div class="filter-area">
                <button class="btn-filter active btn-all" onclick="filterTable('')">ALL</button>
                <?php foreach($typeInfo as $code => $info): ?>
                    <button class="btn-filter" onclick="filterTable('<?= $code ?>')" style="border-bottom: 3px solid <?= $info['color'] ?>" <?= ($counts[$code]==0)?'disabled style="opacity:0.5;"':'' ?>>
                        <?= $code ?> <span class="badge-cnt"><?= $counts[$code] ?></span>
                    </button>
                <?php endforeach; ?>
            </div>
            <div class="table-scroll-container">
                <table id="contactsTable" class="table table-hover table-striped mb-0 w-100">
                    <thead><tr><th width="30">3D</th><th>Chain1</th><th>Res1</th><th>Atom1</th><th>Chain2</th><th>Res2</th><th>Atom2</th><th>Dist(Å)</th><th>Type</th></tr></thead>
                    <tbody>
                        <?php foreach($interactions as $idx => $row): 
                            $code = $row['code'];
                            $bg = isset($typeInfo[$code]) ? $typeInfo[$code]['color'] : '#777';
                        ?>
                        <tr data-idx="<?= $idx ?>" data-type="<?= $code ?>">
                            <td class="text-center"><button class="btn-eye"><i class="bi bi-eye-fill"></i></button></td>
                            <td class="fw-bold text-primary"><?= $row['chain1'] ?></td>
                            <td><?= $row['res1_name'] ?><?= $row['res1_num'] ?></td>
                            <td class="text-muted small"><?= $row['atom1'] ?></td>
                            <td class="fw-bold text-danger"><?= $row['chain2'] ?></td>
                            <td><?= $row['res2_name'] ?><?= $row['res2_num'] ?></td>
                            <td class="text-muted small"><?= $row['atom2'] ?></td>
                            <td class="fw-bold"><?= number_format($row['distance'], 2) ?></td>
                            <td><span class="badge-type" style="background:<?= $bg ?>"><?= $code ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="panel-box">
            <div class="panel-header">
                <span><i class="bi bi-box-seam me-2"></i>3D Visualization</span>
                <button class="btn btn-sm btn-link text-decoration-none p-0" onclick="downloadPDB()">Download PDB</button>
            </div>
            <div class="viewer-toolbar">
                <div class="tool-group">
                    <div class="btn-group btn-group-sm">
                        <button class="btn-tool btn-style active" data-style="cartoon">Cartoon</button>
                        <button class="btn-tool btn-style" data-style="stick">Stick</button>
                        <button class="btn-tool btn-style" data-style="sphere">Sphere</button>
                    </div>
                </div>
                <div class="tool-group">
                    <select id="sel-color" class="form-select form-select-sm py-0" style="width:90px;">
                        <option value="spectrum">Color</option><option value="chain">Chain</option><option value="ss">Sec.Str</option>
                    </select>
                </div>
                <div class="tool-group">
                     <span class="tool-label me-1">Opacity</span>
                     <input type="range" id="rng-opacity" min="0" max="100" value="100">
                </div>
                <div class="tool-group border-start ps-2">
                    <button class="btn-tool" id="btnSurf">Surf</button>
                    <button class="btn-tool text-danger" id="btnReset" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></button>
                </div>
            </div>
            <div class="viewer-container"><div id="viewer_3d" style="width: 100%; height: 100%;"></div></div>
        </div>
    </div>
</div>

<div class="modal fade" id="mapModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header py-2">
                <h5 class="modal-title fs-6 fw-bold">Contact Map</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-2 mb-2">
                    <div class="col-md-3"><label class="small text-muted">Chain X</label><select id="mapChainX" class="form-select form-select-sm"></select></div>
                    <div class="col-md-3"><label class="small text-muted">Chain Y</label><select id="mapChainY" class="form-select form-select-sm"></select></div>
                    <div class="col-md-6 text-end"><button class="btn btn-success btn-sm mt-3" onclick="downloadMapImage()">Save Figure</button></div>
                </div>
                <div id="modalPlotArea" style="width: 100%; height: 500px;"></div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://3Dmol.csb.pitt.edu/build/3Dmol-min.js"></script>
<script src="https://cdn.plot.ly/plotly-2.20.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

<script>
    // --- VARIÁVEIS GLOBAIS (CRÍTICO PARA FUNCIONAR TUDO) ---
    const GLOBAL_DATA = <?= json_encode($interactions) ?>;
    const GLOBAL_PDB = <?= json_encode($pdb_content) ?>;
    const COLORS = <?= json_encode($jsColors) ?>; COLORS['OT']='#777';
    const TYPE_INFO = <?= json_encode($typeInfo) ?>;

    let viewer; // Instância do 3Dmol
    let table;  // Instância do DataTables
    let vState = { style: 'cartoon', colorScheme: 'spectrum', surfaceActive: false, opacity: 1.0 };

    $(document).ready(function() {
        // Init Plugins
        [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]')).map(function (el) { return new bootstrap.Tooltip(el); });
        
        table = $('#contactsTable').DataTable({ dom: 'rt', paging: false, ordering: true, info: false });

        // Inicializa Visualizador
        initViewer();

        // ---------------- EVENTOS (JQUERY) ----------------
        
        // Clique no Olho (Foco)
        $('#contactsTable tbody').on('click', '.btn-eye', function(e) {
            e.stopPropagation();
            let tr = $(this).closest('tr');
            $('#contactsTable tbody tr').removeClass('active-row');
            tr.addClass('active-row');
            focus3D(tr.data('idx'));
        });

        // Controles do Visualizador (Toolbar)
        $('.btn-style').on('click', function() {
            $('.btn-style').removeClass('active');
            $(this).addClass('active');
            vState.style = $(this).data('style');
            applyStyle();
        });

        $('#sel-color').on('change', function() {
            vState.colorScheme = $(this).val();
            applyStyle();
        });

        $('#rng-opacity').on('input', function() {
            vState.opacity = $(this).val() / 100;
            applyStyle();
        });

        $('#btnSurf').on('click', function() {
            vState.surfaceActive = !vState.surfaceActive;
            $(this).toggleClass('active');
            applyStyle();
        });

        $('#btnReset').on('click', function() {
            resetView();
        });

        // Controles Mapa & Download
        setupMapControls();
        $('#mapModal').on('shown.bs.modal', updateMap);
        $('#mapChainX, #mapChainY').on('change', updateMap);
        document.getElementById('btn-main-download').addEventListener('click', forceDownloadCSV);
    });

    // ---------------- FUNÇÕES DE VISUALIZAÇÃO 3D ----------------

    function initViewer() {
        viewer = $3Dmol.createViewer($('#viewer_3d'), { backgroundColor: 'white' });
        if(GLOBAL_PDB) { 
            viewer.addModel(GLOBAL_PDB, "pdb"); 
            applyStyle(); 
            viewer.zoomTo(); 
            viewer.render(); 
        }
    }

    function applyStyle() {
        if(!viewer) return;
        viewer.removeAllShapes(); 
        viewer.removeAllSurfaces(); 
        viewer.removeAllLabels();
        
        // Ao aplicar estilo global, removemos a seleção de "foco"
        // para garantir que a opacidade se aplique a tudo corretamente
        let op = vState.opacity;
        let props = { opacity: op };
        
        // Define esquema de cores
        if(vState.colorScheme === 'spectrum') props.color = 'spectrum';
        else if(vState.colorScheme === 'chain') props.colorscheme = 'chainHetatm';
        else if(vState.colorScheme === 'ss') props.colorscheme = 'ssPyMOL';

        let styleObj = {};
        if(vState.style === 'cartoon') styleObj.cartoon = props;
        else if(vState.style === 'stick') styleObj.stick = props;
        else if(vState.style === 'sphere') styleObj.sphere = {...props, scale:0.85};
        
        viewer.setStyle({}, styleObj); // Aplica a TODOS os átomos

        if(vState.surfaceActive) { 
            viewer.addSurface($3Dmol.SurfaceType.VDW, {...props, opacity: 0.6 * op}); 
        }
        viewer.render();
    }

    function focus3D(idx) {
        let data = GLOBAL_DATA[idx];
        let code = data.code; 
        let color = COLORS[code] || '#777';

        viewer.removeAllShapes(); 
        viewer.removeAllLabels();
        
        // Ghost Mode (Fundo transparente)
        viewer.setStyle({}, { cartoon: { opacity: 0.15, color: '#d9d9d9' } });

        // Resíduos (Sticks)
        let sel = { chain: [data.chain1, data.chain2], resi: [data.res1_num, data.res2_num] };
        viewer.addStyle(sel, { stick: { radius: 0.2, hidden: false, colorscheme: 'Jmol' } });

        // Átomos (Esferas)
        let s1 = {chain:data.chain1, resi:data.res1_num, atom:data.atom1};
        let s2 = {chain:data.chain2, resi:data.res2_num, atom:data.atom2};
        viewer.addStyle(s1, { sphere: { radius: 0.6, color: color } });
        viewer.addStyle(s2, { sphere: { radius: 0.6, color: color } });

        // Labels e Distância
        let at1 = viewer.selectedAtoms(s1);
        let at2 = viewer.selectedAtoms(s2);

        if(at1.length > 0 && at2.length > 0) {
            let p1 = at1[0];
            let p2 = at2[0];
            
            // Cálculo seguro da distância
            let dVal = parseFloat(data.distance);
            if(isNaN(dVal)) dVal = Math.sqrt(Math.pow(p1.x-p2.x,2)+Math.pow(p1.y-p2.y,2)+Math.pow(p1.z-p2.z,2));

            // Linha
            viewer.addCylinder({start:{x:p1.x,y:p1.y,z:p1.z}, end:{x:p2.x,y:p2.y,z:p2.z}, radius:0.08, color:color, dashed:true});
            
            // Etiquetas Átomos
            let ls = {backgroundColor:'rgba(255,255,255,0.85)', fontColor:'black', fontSize:10, padding:2, borderRadius:2, inFront:true};
            viewer.addLabel(`${p1.resn}${p1.resi}.${p1.atom}`, {...ls, position:p1});
            viewer.addLabel(`${p2.resn}${p2.resi}.${p2.atom}`, {...ls, position:p2});
            
            // Etiqueta Distância (Centralizada e Fixa)
            let mp = {x:(p1.x+p2.x)/2, y:(p1.y+p2.y)/2, z:(p1.z+p2.z)/2};
            viewer.addLabel(dVal.toFixed(2)+" Å", {
                position: mp, 
                backgroundColor: color, 
                fontColor: 'white', 
                fontSize: 14, 
                padding: 4, 
                borderRadius: 4,
                showBackground: true,
                inFront: true // Força ficar na frente
            });
            
            viewer.zoomTo(sel, 800);
        }
        viewer.render();
    }

    function resetView() {
        vState = { style: 'cartoon', colorScheme: 'spectrum', surfaceActive: false, opacity: 1.0 };
        $('.btn-style').removeClass('active'); $('.btn-style:contains("Cartoon")').addClass('active');
        $('#sel-color').val('spectrum'); 
        $('#rng-opacity').val(100); 
        $('#btnSurf').removeClass('active');
        
        applyStyle(); 
        viewer.zoomTo(null, 1000);
    }

    // ---------------- FUNÇÕES DE UTILIDADE ----------------

    function forceDownloadCSV() {
        if (!GLOBAL_DATA || GLOBAL_DATA.length === 0) { alert("No data available to download."); return; }
        
        let csvContent = "\uFEFFChain1,Res1,Atom1,Chain2,Res2,Atom2,Dist(A),Type,Code\n";
        GLOBAL_DATA.forEach(row => {
            let prettyType = (TYPE_INFO[row.code]) ? TYPE_INFO[row.code]['name'] : row.type;
            let line = [
                row.chain1, row.res1_name+row.res1_num, row.atom1,
                row.chain2, row.res2_name+row.res2_num, row.atom2,
                row.distance, prettyType, row.code
            ].join(",");
            csvContent += line + "\n";
        });

        const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement("a");
        link.href = URL.createObjectURL(blob);
        link.download = "RNApedia_Interactions.csv";
        document.body.appendChild(link); link.click(); document.body.removeChild(link);
    }

    function downloadPDB() {
        if(!GLOBAL_PDB) return;
        let blob = new Blob([GLOBAL_PDB], {type: "text/plain"});
        let a = document.createElement('a'); a.href = URL.createObjectURL(blob); a.download = "structure.pdb"; a.click();
    }

    function filterTable(type) {
        $('.btn-filter').removeClass('active');
        if(type === '') $('.btn-all').addClass('active');
        else $(`.btn-filter[onclick="filterTable('${type}')"]`).addClass('active');
        table.column(8).search(type, true, false).draw();
    }
    
    // Mapa
    function setupMapControls() {
        let c = new Set(); GLOBAL_DATA.forEach(i=>{c.add(i.chain1);c.add(i.chain2)});
        let h = Array.from(c).sort().map(x=>`<option value="${x}">${x}</option>`).join('');
        $('#mapChainX, #mapChainY').html(h).val(Array.from(c)[0]);
    }
    function updateMap() {
        let cx=$('#mapChainX').val(), cy=$('#mapChainY').val();
        let x=[],y=[],c=[],t=[];
        GLOBAL_DATA.forEach(d=>{
            let color = COLORS[d.code] || '#777';
            if(d.chain1===cx && d.chain2===cy) { x.push(d.res1_num); y.push(d.res2_num); c.push(color); t.push(d.type); }
            else if(cx!==cy && d.chain1===cy && d.chain2===cx) { x.push(d.res2_num); y.push(d.res1_num); c.push(color); t.push(d.type); }
        });
        Plotly.newPlot('modalPlotArea', [{x:x, y:y, mode:'markers', marker:{size:8, color:c}, text:t, type:'scatter'}], {xaxis:{title:`Chain ${cx}`}, yaxis:{title:`Chain ${cy}`}, margin:{t:20,l:40,r:20,b:40}, showlegend:false});
    }
    function downloadMapImage() { Plotly.downloadImage('modalPlotArea', {format:'png', height:600, width:800, filename:'contact_map'}); }
</script>
<?= $this->endSection() ?>