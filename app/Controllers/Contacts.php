<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Contacts extends Controller
{
    /**
     * Página de análise de contatos
     * - NÃO recalcula contatos
     * - Lê o arquivo *_contacts.csv já existente em public/data/structures/{id}/
     * - Lê o PDB já salvo em public/data/structures/{id}/{id}.pdb
     */
    public function analysis($id)
    {
        $structuresDir = FCPATH . "data/structures/" . $id . "/";

        if (!is_dir($structuresDir)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Structure folder not found: {$id}");
        }

        // 1) CSV de contatos já calculado
        $csvFiles = glob($structuresDir . "*_contacts.csv");
        if (!$csvFiles || !file_exists($csvFiles[0])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Contacts CSV not found for: {$id}");
        }
        $csvPath = $csvFiles[0];
        $pdb_filename = basename($csvPath);

        // 2) PDB já existente
        $pdbPath = $structuresDir . $id . ".pdb";
        $pdb_content = file_exists($pdbPath) ? file_get_contents($pdbPath) : '';

        // 3) Parse do CSV -> $interactions no formato esperado pelo results.php
        $lines = file($csvPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if (!$lines || count($lines) < 2) {
            // Sem dados
            $interactions = [];
            return view('contacts_analysis', compact('id', 'interactions', 'pdb_content', 'pdb_filename'));
        }

        // Primeira linha pode ser header (na RNAPEDIA costuma ter um header "Chain Res ResName Atom ...")
        // Vamos detectar se a linha 0 tem texto não-numérico típico.
        $first = str_getcsv($lines[0]);
        $hasHeader = true;

        // heurística: se colunas 1 e 5 não são números, é header
        // (normal: res1_num e res2_num são numéricos)
        $c1 = $first[1] ?? '';
        $c5 = $first[5] ?? '';
        if (is_numeric($c1) && is_numeric($c5)) {
            $hasHeader = false;
        }

        $startIdx = $hasHeader ? 1 : 0;

        $interactions = [];
        for ($i = $startIdx; $i < count($lines); $i++) {
            $row = str_getcsv($lines[$i]);

            // Formato esperado do CSV original da sua tabela:
            // 0 chain1 | 1 res1_num | 2 res1_name | 3 atom1 | 4 chain2 | 5 res2_num | 6 res2_name | 7 atom2 | 8 distance | 9 contact/type
            $chain1    = trim($row[0] ?? '');
            $res1_num  = trim($row[1] ?? '');
            $res1_name = trim($row[2] ?? '');
            $atom1     = trim($row[3] ?? '');

            $chain2    = trim($row[4] ?? '');
            $res2_num  = trim($row[5] ?? '');
            $res2_name = trim($row[6] ?? '');
            $atom2     = trim($row[7] ?? '');

            $distance  = trim($row[8] ?? '');
            $typeRaw   = trim($row[9] ?? '');

            if ($chain1 === '' && $chain2 === '') continue;

            // Padroniza "type" para bater com o seu results.php (ele faz strpos em "hydrogen", "hydrophobic"...)
            // Se vier "HB" / "HY" apenas, vamos mapear para nomes:
            $tUpper = strtoupper($typeRaw);
            if ($tUpper === 'HB') $type = 'hydrogen bond';
            elseif ($tUpper === 'HY') $type = 'hydrophobic';
            elseif ($tUpper === 'SB') $type = 'salt bridge';
            elseif ($tUpper === 'AT') $type = 'attractive';
            elseif ($tUpper === 'RE') $type = 'repulsive';
            elseif ($tUpper === 'DS') $type = 'disulfide';
            else $type = $typeRaw; // já pode vir completo

            $interactions[] = [
                'type'      => $type,
                'chain1'    => $chain1,
                'res1_name' => $res1_name,
                'res1_num'  => (int)$res1_num,
                'atom1'     => $atom1,
                'chain2'    => $chain2,
                'res2_name' => $res2_name,
                'res2_num'  => (int)$res2_num,
                'atom2'     => $atom2,
                'distance'  => is_numeric($distance) ? (float)$distance : $distance,
            ];
        }

        return view('contacts_analysis', [
            'id'           => $id,
            'pdb_filename' => $pdb_filename,
            'pdb_content'  => $pdb_content,
            'interactions' => $interactions,
        ]);
    }
}
