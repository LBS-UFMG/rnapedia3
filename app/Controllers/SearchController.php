<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class SearchController extends Controller
{
    // Renderiza a view principal
    public function index()
    {
        return view('search');
    }

    // Processa a busca (AJAX)
    public function query()
    {
        // getVar aceita tanto GET quanto POST (importante para sequências longas)
        $q = strtoupper(trim($this->request->getVar('q')));
        $filters = $this->request->getVar('filters');

        // Validação básica
        if (!is_array($filters)) {
            $filters = [];
        }

        if (strlen($q) < 2) {
            return $this->response->setJSON([]);
        }

        // Caminho do arquivo
        $file = FCPATH . 'data/tabelona_completa.csv';
        if (!file_exists($file)) {
            return $this->response->setJSON([]);
        }

        $handle = fopen($file, 'r');
        
        // Lê cabeçalho
        $header = fgetcsv($handle);
        if (!$header) {
            fclose($handle);
            return $this->response->setJSON([]);
        }
        
        // Mapeia colunas (Nome => Índice numérico)
        $cols = array_flip($header); 

        $results = [];

        // Loop linha a linha
        while (($row = fgetcsv($handle)) !== false) {

            // Prepara os campos para checagem (evita erro de índice indefinido)
            $fieldsCheck = [
                'rna_sequence'           => isset($cols['rna_sequence']) ? strtoupper($row[$cols['rna_sequence']] ?? '') : '',
                'protein_sequence'       => isset($cols['protein_sequence']) ? strtoupper($row[$cols['protein_sequence']] ?? '') : '',
                'rna_chain_organism'     => isset($cols['rna_chain_organism']) ? strtoupper($row[$cols['rna_chain_organism']] ?? '') : '',
                'protein_chain_organism' => isset($cols['protein_chain_organism']) ? strtoupper($row[$cols['protein_chain_organism']] ?? '') : '',
                'rna_type'               => isset($cols['rna_type']) ? strtoupper($row[$cols['rna_type']] ?? '') : '',
                'pdb_id'                 => isset($cols['PDB_ID']) ? strtoupper($row[$cols['PDB_ID']] ?? '') : ''
            ];

            // Verifica filtros
            foreach ($filters as $f) {
                if (isset($fieldsCheck[$f]) && str_contains($fieldsCheck[$f], $q)) {
                    
                    $results[] = [
                        'rpid'       => $row[$cols['estrutura'] ?? 0], 
                        'pdb_id'     => $row[$cols['PDB_ID'] ?? 0],
                        'title'      => $row[$cols['TITLE'] ?? 0],
                        'resolution' => $row[$cols['RESOLUTION'] ?? 0],
                        'rna_type'   => $row[$cols['rna_type'] ?? 0]
                    ];
                    
                    break; // Achou? Pula pra próxima linha
                }
            }

            // LIMITE AUMENTADO PARA PAGINAÇÃO
            // Retorna até 500 resultados para o DataTables paginar no front-end
            if (count($results) >= 500) { 
                break;
            }
        }

        fclose($handle);

        return $this->response->setJSON($results);
    }
}