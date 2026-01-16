<?= $this->extend('template') ?>
<?= $this->section('conteudo') ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<script src="https://3dmol.csb.pitt.edu/build/3Dmol-min.js"></script>

<style>
  :root{
    --rna-navy:#031430;
    --rna-navy-2:#0b2b4b;
    --rna-bg:#f6f8fb;
    --rna-card:#ffffff;
    --rna-border:#e6eaf0;
    --rna-muted:#6b7280;

    --block-complex:#031430;
    --block-rna:#ff2233;
    --block-protein:#16a34a;

    --cta:#60a5fa;
  }

  body{ background:var(--rna-bg); }

  /* ===============================
     CARDS E LAYOUT
     =============================== */
  .rp-card{
    background:var(--rna-card);
    border:1px solid var(--rna-border);
    border-radius:12px;
    box-shadow:0 2px 10px rgba(0,0,0,.04);
    overflow: visible;
    position: relative;
  }

  .rp-card.block-left{ border-left: 8px solid var(--block-complex); }
  .rp-card.block-left.rna{ border-left-color: var(--block-rna); }
  .rp-card.block-left.prot{ border-left-color: var(--block-protein); }

  .rp-card-head{
    padding:12px 16px;
    border-bottom:1px solid #eef2f7;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:10px;
    background:#fff;
  }

  .rp-card-body{ padding:16px; overflow-x:auto; }

  .rp-title{ font-weight:900; letter-spacing:.2px; color:var(--rna-navy); }
  .rp-subtle{ color:var(--rna-muted); font-size:.92rem; }

  /* ===============================
     ÍCONES DE AJUDA
     =============================== */
  .help-ico{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    width:18px;
    height:18px;
    border-radius:50%;
    background:#0f172a;
    color:#fff;
    font-size:11px;
    font-weight:700;
    cursor:pointer;
    text-decoration:none;
    margin-left:6px;
    flex-shrink:0;
    vertical-align:middle;
    transform: translateY(-1px);
  }
  .help-ico:hover{ opacity:.9; color:#fff; }

  /* Dropdown */
  .dropdown-menu .dropdown-item{
    display:flex !important;
    align-items:center !important;
    justify-content:space-between !important;
    gap:12px;
    padding:8px 16px;
    white-space:nowrap !important;
  }
  .dropdown-menu .dropdown-item .dd-text{ display:inline-block; min-width:0; }
  .dropdown-menu .help-ico{ margin-left:0 !important; transform:none !important; vertical-align:middle !important; }

  /* ===============================
     BOTÕES
     =============================== */
  .btn-primary-clean{
    background:var(--rna-navy-2); color:#fff;
    border:1px solid var(--rna-navy-2);
    border-radius:12px; padding:10px 14px;
    font-weight:900; display:inline-flex;
    align-items:center; gap:10px;
    white-space:nowrap; box-shadow:0 6px 16px rgba(3,20,48,.18);
    text-decoration:none;
  }
  .btn-primary-clean:hover{ opacity:.92; color:#fff; }

  .btn-outline-clean{
    background:#fff; color:var(--rna-navy-2);
    border:1px solid #cbd5e1; border-radius:12px;
    padding:10px 12px; font-weight:900;
    display:inline-flex; align-items:center;
    gap:10px; white-space:nowrap;
    text-decoration:none;
  }
  .btn-outline-clean:hover{ background:#f8fafc; }

  /* ===============================
     VISUALIZADOR 3D (FUNDO BRANCO)
     =============================== */
  #viewerEntry3D{
    width:100%;
    border:1px solid #e5e7eb;
    border-radius:12px;
    background:#ffffff; /* Fundo branco */
    position:sticky;
    top:12px;
    box-shadow:0 4px 20px rgba(0,0,0,.05);
    overflow:hidden;
  }

  .viewer-head{
    padding:10px 14px;
    border-bottom:1px solid #e5e7eb;
    display:flex; justify-content:space-between; align-items:center;
    background:#fff;
    color:#1e293b;
  }

  .viewer-canvas{ width:100%; height:780px; outline:none; background:#ffffff; } /* Canvas branco */

  /* ===============================
     TABELAS / SEQUÊNCIAS
     =============================== */
  .cta-row{
    display:flex; align-items:center; justify-content:space-between;
    gap:12px; flex-wrap:wrap; padding:12px 14px;
    border-left:6px solid var(--cta);
    background:linear-gradient(90deg, rgba(96,165,250,.10), rgba(255,255,255,1));
    border-radius:12px; border:1px solid var(--rna-border);
    box-shadow:0 2px 10px rgba(0,0,0,.04); margin:12px 0 16px 0;
  }
  .cta-title{ font-weight:900; color:#1e3a8a; margin:0; }
  .cta-meta{ font-size:.9rem; color:var(--rna-muted); }

  .table-striped>tbody>tr:nth-of-type(odd)>* { --bs-table-bg-type:#fafcff; }
  .table th{ color:#334155; font-weight:800; }
  .table td{ color:#111827; }

  .seq-table{ width:100% !important; table-layout:fixed !important; }
  .seq-cell{ width:100% !important; max-width:0 !important; overflow:hidden !important; }

  .sequence-scroll-wrapper{
    width:100% !important;
    max-width:100% !important;
    display:block !important;
    overflow-x:auto !important;
    overflow-y:hidden !important;
    white-space:nowrap !important;
    border:1px solid #e5e7eb;
    border-radius:10px;
    background:#fbfdff;
    padding:10px;
  }

  .residue-pair{ display:inline-block; width:18px; text-align:center; margin-right:1px; vertical-align:bottom; }
  .ruler-num{
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
    font-size:9px; color:#adb5bd; height:12px; line-height:12px; display:block; user-select:none; margin-bottom:3px;
  }
  .seq-letter{
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
    font-size:15px; font-weight:900; cursor:pointer;
    line-height:24px; height:24px;
    display:inline-flex; align-items:center; justify-content:center;
    border-radius:4px;
    transition: background .12s, outline .12s;
  }
  .seq-letter:hover{
    outline:2px solid #0f172a;
    outline-offset:2px;
    background: rgba(15, 23, 42, 0.08);
  }

  .nt-A{ color:#32CD32; } .nt-C{ color:#FFD700; } .nt-G{ color:#FF8C00; } .nt-U{ color:#DC143C; } .nt-T{ color:#DC143C; }

  /* ===============================
     DOT-BRACKET
     =============================== */
  .ss-wrap{
    border:1px solid var(--rna-border); border-radius:12px;
    background:#fff; overflow:hidden; margin-top:10px;
  }
  .ss-head{
    padding:10px 12px; border-bottom:1px solid #eef2f7;
    display:flex; align-items:flex-start; justify-content:space-between; gap:10px;
  }
  .ss-title{ font-weight:900; color:#0f172a; font-size:13px; }
  .ss-sub{ font-size:12px; color:#64748b; }
  .ss-body{ padding:12px; }

  .mono{ font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace; }
  .dotbox{
    border:1px solid #e5e7eb; border-radius:10px;
    background:#fbfdff; padding:10px;
    overflow-x:auto; white-space:nowrap;
    font-size:13px; line-height:1.6;
  }
  .db-dot{ color:#94a3b8; }
  .db-par{ color:#2563eb; font-weight:900; }
  .db-pk1{ color:#16a34a; font-weight:900; }
  .db-pk2{ color:#f59e0b; font-weight:900; }
  .db-pk3{ color:#ef4444; font-weight:900; }
  .db-other{ color:#111827; font-weight:800; }
</style>

<?php
  // === LÓGICA PHP ===
  $path = "data/structures/$id/";

  function helpIcon($title, $content){
    return '<span class="help-ico" tabindex="0" role="button" data-bs-toggle="popover" data-bs-trigger="hover focus" data-bs-title="'.esc($title).'" data-bs-content="'.esc($content).'">?</span>';
  }

  $asa_files = glob($path . "*asa_report.txt");
  $asa_filename = ($asa_files && count($asa_files) > 0) ? basename($asa_files[0]) : null;

  $prot_files = glob($path . "*protein_report.txt");
  $prot_filename = ($prot_files && count($prot_files) > 0) ? basename($prot_files[0]) : null;

  $rna_rep_files = glob($path . "*RNA_report.txt");
  $rna_report_filename = ($rna_rep_files && count($rna_rep_files) > 0) ? basename($rna_rep_files[0]) : null;

  $prot_seq = $protein['seq'] ?? '';
  $prot_len = strlen($prot_seq);

  $rna_seq = $rna['seq'] ?? '';
  $rna_len = strlen($rna_seq);

  $real_rna_chain_id  = $rna['rna_chain_id'] ?? substr($id, 5, 1);
  $real_prot_chain_id = $protein['protein_chain_id'] ?? substr($id, 7, 1);

  function cleanValue($val){
    $v = trim($val ?? '');
    if ($v === '[]' || $v === 'None' || $v === '-') return '';
    return $v;
  }
  $ligands_display = cleanValue($protein['protein_ligands_present'] ?? '');
  $ions_display    = cleanValue($protein['protein_ions_present'] ?? '');

  function getNAClass($base) {
    $b = strtoupper($base);
    if ($b == 'A') return 'nt-A';
    if ($b == 'C') return 'nt-C';
    if ($b == 'G') return 'nt-G';
    if ($b == 'U' || $b == 'T') return 'nt-U';
    return '';
  }

  function getAAColor($aa) {
    $aa_colors = [
      'A'=>'#808080','C'=>'#E6E600','D'=>'#E60A0A','E'=>'#B00000',
      'F'=>'#3232AA','G'=>'#999999','H'=>'#8282D2','I'=>'#0F820F',
      'K'=>'#145AFF','L'=>'#005000','M'=>'#D2D200','N'=>'#00DCDC',
      'P'=>'#DC9682','Q'=>'#00B0B0','R'=>'#00008B','S'=>'#FA9600',
      'T'=>'#A05000','V'=>'#00C000','W'=>'#B45AB4','Y'=>'#800080'
    ];
    return $aa_colors[strtoupper($aa)] ?? '#333';
  }

  // Motifs
  $motif_map = []; $unique_motifs_list = []; $motif_color_map = [];
  $motif_palette = ['#ffadad','#ffd6a5','#fdffb6','#caffbf','#9bf6ff','#a0c4ff','#bdb2ff','#ffc6ff'];
  if (!empty($motifs) && is_array($motifs)) {
    $ci = 0;
    foreach ($motifs as $m) {
      $start = $m['Start'] ?? 0; $end = $m['End'] ?? 0;
      $name = $m['Domain'] ?? 'Unknown'; $pfam = $m['Pfam_ID'] ?? '';
      if ($start > 0 && $end > 0) {
        $label = $name . ($pfam ? " ($pfam)" : "");
        if (!isset($motif_color_map[$label])) {
          $motif_color_map[$label] = $motif_palette[$ci % count($motif_palette)];
          $unique_motifs_list[] = $label; $ci++;
        }
        for ($i = $start; $i <= $end; $i++) $motif_map[$i][] = $label;
      }
    }
  }

  $analysis_url = base_url("contacts/analysis/{$id}");

  $pdb4 = substr($id,0,4);
  $pdb_local_url = base_url() . "data/structures/{$id}/{$id}.pdb";
  $prot_report_url = $prot_filename ? base_url() . "data/structures/{$id}/{$prot_filename}" : null;
  $rna_report_url = $rna_report_filename ? base_url() . "data/structures/{$id}/{$rna_report_filename}" : null;

  $uid = $protein['protein_uniprot_id'] ?? '';
  $uniprot_url = (!empty($uid) && $uid != '-') ? "https://www.uniprot.org/uniprotkb/$uid/entry" : "https://www.uniprot.org/uniprotkb?query=".$pdb4;

  $dssr_dbn_raw = '';
  $rnafold_dbn_raw = '';
  $rnafold_energy = '';

  if (!empty($rna_report_filename) && file_exists($path . $rna_report_filename)) {
    $rep = file_get_contents($path . $rna_report_filename);

    if (preg_match('/^>dssr-2ndstrs\.ct\s*\R([ACGUTacgut]+)\s*\R([().\[\]{}<>]+)\s*$/m', $rep, $m)) {
      $dssr_dbn_raw = trim($m[2]);
    } else if (preg_match('/Source:\s*DSSR.*?\R-+\s*\R\s*>[^\R]*\R\s*([ACGUTacgut]+)\R\s*([().\[\]{}<>]+)\R/s', $rep, $m2)) {
      $dssr_dbn_raw = trim($m2[2]);
    }

    if (preg_match('/Source:\s*RNAfold.*?\R-+\s*\R(?:.*\R)*?\R\s*[ACGUTacgut]+\R\s*([().]+)\s*(\(-?\d+(?:\.\d+)?\))\s*/s', $rep, $m3)) {
      $rnafold_dbn_raw = trim($m3[1]);
      $rnafold_energy  = trim($m3[2]);
    } else if (preg_match('/^([().]+)\s*(\(-?\d+(?:\.\d+)?\))\s*$/m', $rep, $m4)) {
      $rnafold_dbn_raw = trim($m4[1]);
      $rnafold_energy  = trim($m4[2]);
    }
  }
?>

<div class="container py-5">
  <div class="row gx-4 gy-4">
    <div class="col-lg-7 col-12">

      <div class="rp-card block-left">
        <div class="rp-card-head">
          <div>
            <div class="rp-title" style="font-size:28px;"><?= esc($id) ?></div>

            <div class="mt-2 d-flex flex-wrap gap-2">
              <a target="_blank" style="text-decoration:none" href="https://www.rcsb.org/structure/<?= esc($pdb4) ?>">
                <span class="badge bg-dark text-light">PDB</span>
              </a>
              <a target="_blank" style="text-decoration:none" href="<?= esc($uniprot_url) ?>">
                <span class="badge bg-info text-dark">UniProt</span>
              </a>
              <a target="_blank" style="text-decoration:none" href="https://www.rcsb.org/3d-view/<?= esc($pdb4) ?>">
                <span class="badge bg-success">Full 3D-view</span>
              </a>
            </div>

            <div class="rp-subtle mt-2">
              PDB: <strong><?= esc($pdb4) ?></strong> •
              RNA chain: <strong><?= esc($real_rna_chain_id) ?></strong> •
              Protein chain: <strong><?= esc($real_prot_chain_id) ?></strong>
            </div>
          </div>

          <div class="dropdown">
            <button class="dropdown-toggle btn btn-sm text-white" style="background:var(--rna-navy);border-color:var(--rna-navy);" type="button" data-bs-toggle="dropdown">
              Download
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow" style="min-width:280px;">
              <li><h6 class="dropdown-header small text-muted">RNAPEDIA</h6></li>
              <li>
                <a class="dropdown-item" href="<?= esc($pdb_local_url) ?>">
                  <span class="dd-text">PDB</span>
                  <?= helpIcon('Local PDB','data/structures/{id}/{id}.pdb') ?>
                </a>
              </li>
              <li><hr class="dropdown-divider"></li>
              <li><h6 class="dropdown-header small text-muted">RCSB / PDB</h6></li>
              <li>
                <a class="dropdown-item" href="https://files.rcsb.org/view/<?= esc($pdb4) ?>.cif" target="_blank">
                  <span class="dd-text">mmCIF</span>
                  <?= helpIcon('mmCIF','External mmCIF from RCSB') ?>
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="https://files.rcsb.org/view/<?= esc($pdb4) ?>.pdb" target="_blank">
                  <span class="dd-text">Full PDB</span>
                  <?= helpIcon('Full PDB','External PDB from RCSB') ?>
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="https://www.rcsb.org/fasta/entry/<?= esc($pdb4) ?>/display" target="_blank">
                  <span class="dd-text">FASTA</span>
                  <?= helpIcon('FASTA','External FASTA') ?>
                </a>
              </li>
            </ul>
          </div>
        </div>

        <div class="rp-card-body">
          <div class="cta-row">
            <div>
              <h5 class="cta-title">Contacts analysis<?= helpIcon('Contacts analysis','Open contact analysis page for this entry.') ?></h5>
            </div>
            <div class="d-flex gap-2">
              <a class="btn-primary-clean" href="<?= esc($analysis_url) ?>"><i class="bi bi-graph-up"></i> Analyze contacts</a>
            </div>
          </div>

          <div class="table-responsive">
            <table class="table table-striped table-sm align-middle mb-0">
              <tr><th class="col-5">Complex name</th><td><?= esc($complex['TITLE'] ?? ($info[1] ?? '')) ?></td></tr>
              <tr><th>PDB ID</th><td><?= esc($complex['PDB_ID'] ?? $pdb4) ?></td></tr>
              <tr><th>Deposition date</th><td><?= esc($complex['DEPOSITION_DATE'] ?? '') ?></td></tr>
              <tr><th>Experimental method</th><td><?= esc($complex['METHOD'] ?? '') ?></td></tr>
              <tr><th>Resolution (Å)</th><td><?= esc(isset($complex['RESOLUTION']) ? $complex['RESOLUTION'] : '') ?></td></tr>
              <tr><th>Original PDB: Total chains</th><td><?= esc($complex['TOTAL_CHAINS'] ?? '') ?></td></tr>
              <tr><th>Original PDB: Protein chains</th><td><?= esc($complex['TOTAL_PROTEINS'] ?? '') ?></td></tr>
              <tr><th>Original PDB: RNA chains</th><td><?= esc($complex['TOTAL_RNAS'] ?? '') ?></td></tr>
              <tr><th>Total contacts<?= helpIcon('Total contacts','Total interactions for this entry.') ?></th><td><?= esc($complex['total_contacts'] ?? '') ?></td></tr>
              <tr><th>PDBbind v2020<?= helpIcon('PDBbind','Presence in PDBbind v2020 (if available).') ?></th><td><?= esc($complex['pdbbind_v2020'] ?? '') ?></td></tr>
              <tr><th>ProNAB ID<?= helpIcon('ProNAB','Presence in ProNAB (if available).') ?></th><td><?= esc($complex['id_pronab'] ?? '') ?></td></tr>
              <tr><th>Binding affinity (Kd, nM)<?= helpIcon('Kd','Binding affinity in nM.') ?></th><td><?= esc($complex['Kd_nM'] ?? '') ?></td></tr>
              <tr><th>Binding free energy (ΔG)<?= helpIcon('ΔG','Binding free energy.') ?></th><td><?= esc($complex['delta_G'] ?? '') ?></td></tr>
              <tr><th>Total BSA (Å²)<?= helpIcon('BSA','Buried surface area (all atoms).') ?></th><td><?= esc(isset($complex['bsa_all_atoms']) ? explode('.', $complex['bsa_all_atoms'])[0] : '') ?></td></tr>
              <tr><th>Polar BSA (Å²)<?= helpIcon('Polar BSA','Buried surface area (polar).') ?></th><td><?= esc(isset($complex['bsa_all_polar']) ? explode('.', $complex['bsa_all_polar'])[0] : '') ?></td></tr>
              <tr><th>Non-polar BSA (Å²)<?= helpIcon('Non-polar BSA','Buried surface area (non-polar).') ?></th><td><?= esc(isset($complex['bsa_non_polar']) ? explode('.', $complex['bsa_non_polar'])[0] : '') ?></td></tr>
              <tr><th>Protein interface coverage (%)<?= helpIcon('Protein coverage','% interface coverage (protein).') ?></th><td><?= esc($complex['perc_prot_coberta_all'] ?? '') ?></td></tr>
              <tr><th>RNA interface coverage (%)<?= helpIcon('RNA coverage','% interface coverage (RNA).') ?></th><td><?= esc($complex['perc_rna_coberta_all'] ?? '') ?></td></tr>
              <tr><th>Ligands<?= helpIcon('Ligands','Ligands present.') ?></th><td><?= esc($ligands_display) ?></td></tr>
              <tr><th>Ions<?= helpIcon('Ions','Ions present.') ?></th><td><?= esc($ions_display) ?></td></tr>
            </table>
          </div>
        </div>
      </div>

      <div class="rp-card block-left rna mt-4">
        <div class="rp-card-head">
          <div>
            <div class="rp-title" style="font-size:18px;color:var(--block-rna);">RNA</div>
            <div class="rp-subtle">Sequence, composition, dot-bracket</div>
          </div>

          <div class="dropdown">
            <button class="dropdown-toggle btn btn-sm text-white" style="background:var(--rna-navy);border-color:var(--rna-navy);" type="button" data-bs-toggle="dropdown">
              Download
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow" style="min-width:280px;">
              <li><h6 class="dropdown-header small text-muted">REPORT</h6></li>
              <?php if ($rna_report_url): ?>
                <li>
                  <a class="dropdown-item" href="<?= esc($rna_report_url) ?>" target="_blank">
                    <span class="dd-text">RNA report</span>
                    <?= helpIcon('RNA report','*_RNA_report.txt') ?>
                  </a>
                </li>
              <?php else: ?>
                <li><span class="dropdown-item disabled text-muted">RNA report (N/A)</span></li>
              <?php endif; ?>
            </ul>
          </div>
        </div>

        <div class="rp-card-body">
          <div class="table-responsive">
            <table class="table table-striped table-sm align-middle seq-table">
              <tr><th class="col-4">RNA chain ID</th><td><?= esc($real_rna_chain_id) ?></td></tr>
              <tr><th>RNA description</th><td><?= esc($rna['rna_chain_description'] ?? '') ?></td></tr>
              <tr><th>Source organism</th><td><?= esc($rna['rna_chain_organism'] ?? '') ?></td></tr>
              <tr><th>RNA type<?= helpIcon('RNA type','Classification of RNA.') ?></th><td><?= esc($rna['type'] ?? '') ?></td></tr>
              <tr><th>RNA length (nt)</th><td><?= esc($info[3] ?? '') ?></td></tr>
              <tr><th>RNA modifications<?= helpIcon('Modifications','RNA modifications list.') ?></th><td><?= esc(cleanValue($rna['modifications'] ?? '')) ?></td></tr>

              <tr>
                <th>GC content (%)<?= helpIcon('GC content','Percentage of G+C nucleotides.') ?></th>
                <td>
                  <div class="progress" style="height:20px;">
                    <?php $gc = intval($rna['GC_content'] ?? 0); ?>
                    <div class="progress-bar bg-warning text-dark" role="progressbar" style="width: <?= $gc ?>%;">
                      <?= $gc ?>%
                    </div>
                  </div>
                </td>
              </tr>

              <tr>
                <th>Base composition</th>
                <td>
                  <span class="badge bg-success me-1">A: <?= esc($rna['A'] ?? '') ?></span>
                  <span class="badge bg-warning text-dark me-1">C: <?= esc($rna['C'] ?? '') ?></span>
                  <span class="badge bg-warning text-dark me-1">G: <?= esc($rna['G'] ?? '') ?></span>
                  <span class="badge bg-danger me-1">U: <?= esc($rna['U'] ?? '') ?></span>
                </td>
              </tr>

              <tr><th colspan="2">RNA sequence</th></tr>
              <tr>
                <td colspan="2" class="p-2 seq-cell">
                  <div class="sequence-scroll-wrapper">
                    <?php if ($rna_len > 0): ?>
                      <?php for ($i=0; $i<$rna_len; $i++):
                        $nt = $rna_seq[$i]; $pos=$i+1; $nt_class=getNAClass($nt);
                      ?>
                        <div class="residue-pair">
                          <span class="ruler-num"><?= ($pos===1 || $pos%10===0) ? $pos : '&nbsp;' ?></span>
                          <span class="seq-letter <?= esc($nt_class) ?>" title="Position: <?= $pos ?>"><?= esc($nt) ?></span>
                        </div>
                      <?php endfor; ?>
                    <?php else: ?>
                      <span class="text-muted">No sequence available.</span>
                    <?php endif; ?>
                  </div>
                </td>
              </tr>
            </table>
          </div>

          <div class="ss-wrap">
            <div class="ss-head">
              <div>
                <div class="ss-title">Dot-bracket (DSSR)<?= helpIcon('DSSR dot-bracket','Parsed directly from *_RNA_report.txt (structure-based).') ?></div>
                <div class="ss-sub">Source: <?= esc($rna_report_filename ?? 'N/A') ?></div>
              </div>
              <div class="small text-muted">
                Len: <strong><?= $dssr_dbn_raw ? strlen($dssr_dbn_raw) : 0 ?></strong><?= helpIcon('Length','Dot-bracket length.') ?>
              </div>
            </div>
            <div class="ss-body">
              <div id="dssrDot" class="dotbox mono"></div>
            </div>
          </div>

          <div class="ss-wrap">
            <div class="ss-head">
              <div>
                <div class="ss-title">Dot-bracket (RNAfold)<?= helpIcon('RNAfold dot-bracket','Parsed directly from *_RNA_report.txt and keeps free energy.') ?></div>
                <div class="ss-sub">
                  Free energy: <strong><?= esc($rnafold_energy ?: 'N/A') ?></strong><?= helpIcon('Energy','Free energy extracted from RNAfold line.') ?>
                </div>
              </div>
              <div class="small text-muted">
                Len: <strong><?= $rnafold_dbn_raw ? strlen($rnafold_dbn_raw) : 0 ?></strong><?= helpIcon('Length','Dot-bracket length.') ?>
              </div>
            </div>
            <div class="ss-body">
              <div id="rnafoldDot" class="dotbox mono"></div>
            </div>
          </div>
        </div>
      </div>

      <div class="rp-card block-left prot mt-4">
        <div class="rp-card-head">
          <div>
            <div class="rp-title" style="font-size:18px;color:var(--block-protein);">Protein</div>
            <div class="rp-subtle">Sequence & annotation</div>
          </div>

          <div class="dropdown">
            <button class="dropdown-toggle btn btn-sm text-white" style="background:var(--rna-navy);border-color:var(--rna-navy);" type="button" data-bs-toggle="dropdown">
              Download
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow" style="min-width:280px;">
              <li><h6 class="dropdown-header small text-muted">REPORT</h6></li>
              <?php if ($prot_report_url): ?>
                <li>
                  <a class="dropdown-item" href="<?= esc($prot_report_url) ?>" target="_blank">
                    <span class="dd-text">Protein report</span>
                    <?= helpIcon('Protein report','*_protein_report.txt') ?>
                  </a>
                </li>
              <?php else: ?>
                <li><span class="dropdown-item disabled text-muted">Protein report (N/A)</span></li>
              <?php endif; ?>
            </ul>
          </div>
        </div>

        <div class="rp-card-body">
          <div class="table-responsive">
            <table class="table table-striped table-sm align-middle seq-table">
              <tr><th class="col-4">Protein chain ID</th><td><?= esc($real_prot_chain_id) ?></td></tr>
              <tr><th>Protein description</th><td><?= esc($protein['protein_chain_description'] ?? '') ?></td></tr>
              <tr><th>Source organism</th><td><?= esc($protein['protein_chain_organism'] ?? '') ?></td></tr>
              <tr><th>UniProt ID</th><td><?= esc((!empty($protein['protein_uniprot_id']) && $protein['protein_uniprot_id']!='-')?$protein['protein_uniprot_id']:'') ?></td></tr>
              <tr><th>Protein length (aa)</th><td><?= esc($info[4] ?? '') ?></td></tr>
              <tr><th>Molecular weight (kDa)<?= helpIcon('MW','Molecular weight in kDa.') ?></th><td><?= isset($protein['molecular_weight']) ? esc(number_format(($protein['molecular_weight']/1000),2)) : '' ?></td></tr>
              <tr><th>Isoelectric point (pI)<?= helpIcon('pI','Isoelectric point.') ?></th><td><?= isset($protein['isoelectric_point']) ? esc(number_format($protein['isoelectric_point'],2)) : '' ?></td></tr>
              <tr><th>Average hydrophobicity<?= helpIcon('Hydrophobicity','Average hydrophobicity score.') ?></th><td><?= isset($protein['protein_hydrophobicity_avg']) ? esc(number_format($protein['protein_hydrophobicity_avg'],2)) : '' ?></td></tr>
              <tr><th>Aromaticity<?= helpIcon('Aromaticity','Aromaticity score.') ?></th><td><?= isset($protein['aromaticity']) ? esc(number_format($protein['aromaticity'],2)) : '' ?></td></tr>
              <tr><th>Instability index<?= helpIcon('Instability','Instability index.') ?></th><td><?= isset($protein['instability']) ? esc(number_format($protein['instability'],2)) : '' ?></td></tr>

              <tr>
                <th colspan="2">
                  Protein sequence
                  <?php if (!empty($unique_motifs_list)): ?>
                    <div class="mt-2 p-2 bg-white border rounded small">
                      <strong>Motifs:</strong>
                      <?php foreach ($unique_motifs_list as $m_name):
                        $bg = $motif_color_map[$m_name] ?? '#eee';
                      ?>
                        <span class="badge text-dark ms-1 border" style="background-color:<?= esc($bg) ?>;"><?= esc($m_name) ?></span>
                      <?php endforeach; ?>
                    </div>
                  <?php endif; ?>
                </th>
              </tr>
              <tr>
                <td colspan="2" class="p-2 seq-cell">
                  <div class="sequence-scroll-wrapper">
                    <?php if ($prot_len > 0): ?>
                      <?php for($i=0;$i<$prot_len;$i++):
                        $aa=$prot_seq[$i]; $pos=$i+1;
                        $text_color=getAAColor($aa);
                        $is_motif=isset($motif_map[$pos]);
                        $bg_style=$is_motif ? "background-color: ".$motif_color_map[$motif_map[$pos][0]]."; border-bottom: 3px solid #ffc107;" : "";
                        $tip=$is_motif ? "Motif: ".implode(', ', array_unique($motif_map[$pos])) : "Position: $pos";
                      ?>
                        <div class="residue-pair">
                          <span class="ruler-num"><?= ($pos===1 || $pos%10===0) ? $pos : '&nbsp;' ?></span>
                          <span class="seq-letter" style="color:<?= esc($text_color) ?>; <?= esc($bg_style) ?>" title="<?= esc($tip) ?>"><?= esc($aa) ?></span>
                        </div>
                      <?php endfor; ?>
                    <?php else: ?>
                      <span class="text-muted">No sequence available.</span>
                    <?php endif; ?>
                  </div>
                </td>
              </tr>
            </table>
          </div>
        </div>
      </div>

    </div>

    <div class="col-lg-5 col-12">
      <div id="viewerEntry3D">
        <div class="viewer-head">
          <div class="fw-bold">
            3D layered view<?= helpIcon('3D layered view','Chain-based coloring + Transparent Surface.') ?>
          </div>
          <div class="d-flex gap-2">
            <a class="btn-outline-clean py-1 px-2" href="<?= esc($pdb_local_url) ?>" target="_blank" style="border-radius:10px;font-weight:900;">
              <i class="bi bi-download"></i> PDB<?= helpIcon('Download PDB','Download local PDB file.') ?>
            </a>
            <button class="btn-outline-clean py-1 px-2" type="button" id="btnReset3D" style="border-radius:10px;font-weight:900;">
              <i class="bi bi-arrow-counterclockwise"></i> Reset<?= helpIcon('Reset view','Reset camera/zoom.') ?>
            </button>
          </div>
        </div>
        <div id="viewerEntry3DCanvas" class="viewer-canvas"></div>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  // Inicializa popovers do Bootstrap
  $(function () {
    if (window.bootstrap && bootstrap.Popover) {
      document.querySelectorAll('[data-bs-toggle="popover"]').forEach(el => new bootstrap.Popover(el, { container: 'body' }));
    }
  });

  // Dados vindos do PHP
  const DSSR = <?= json_encode($dssr_dbn_raw ?? '') ?>;
  const RNAFOLD = <?= json_encode($rnafold_dbn_raw ?? '') ?>;
  const PDB_URL = <?= json_encode($pdb_local_url ?? '') ?>;

  // Função para renderizar Dot-bracket
  function colorize(dbn){
    const s = (dbn||'').trim();
    if(!s) return "<span class='text-muted'>No dot-bracket available.</span>";
    let out='';
    for(let i=0;i<s.length;i++){
      const ch=s[i];
      if(ch==='.') out+=`<span class="db-dot">.</span>`;
      else if(ch==='('||ch===')') out+=`<span class="db-par">${ch}</span>`;
      else if(ch==='['||ch===']') out+=`<span class="db-pk1">${ch}</span>`;
      else if(ch==='{'||ch==='}') out+=`<span class="db-pk2">${ch}</span>`;
      else if(ch==='<'||ch==='>') out+=`<span class="db-pk3">${ch}</span>`;
      else out+=`<span class="db-other">${ch}</span>`;
    }
    return out;
  }

  document.getElementById('dssrDot').innerHTML = colorize(DSSR);
  document.getElementById('rnafoldDot').innerHTML = colorize(RNAFOLD);

  // --- CONFIGURAÇÃO 3D (ATUALIZADO) ---
  let v = null;

  function init3D(){
    const target = document.getElementById("viewerEntry3DCanvas");
    if(!target || !window.$3Dmol) return;

    // Fundo BRANCO (#ffffff)
    v = $3Dmol.createViewer(target, { backgroundColor: "#ffffff" });

    $.get(PDB_URL)
      .done(function(pdb){
        v.addModel(pdb, "pdb");
        v.setStyle({}, {}); 

        // 1. Aplica estilo Cartoon e colore cada CADEIA com uma cor diferente
        v.setStyle({}, {
          cartoon: { colorscheme: 'chain', opacity: 1.0, thickness: 0.4 }
        });

        // 2. Adiciona superfície (herda a cor da cadeia automaticamente se não definirmos 'color')
        v.addSurface($3Dmol.SurfaceType.SAS, {
          opacity: 0.4
        }, {});

        v.zoomTo();
        v.render();
      })
      .fail(function(){
        target.innerHTML = "<div class='alert alert-danger m-3'>Failed to load PDB file.</div>";
      });
  }

  setTimeout(init3D, 100);

  $("#btnReset3D").on("click", function(){
    if(!v) return;
    v.zoomTo();
    v.render();
  });
</script>
<?= $this->endSection() ?>