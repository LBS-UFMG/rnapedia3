<?php

namespace App\Controllers;

class Tools extends BaseController
{
    public function index()
    {
        return view('tools/input_page');
    }

    public function analyze()
    {
        // 1. RECEBE OS DADOS DO FORMULÁRIO
        $file = $this->request->getFile('structureFile');
        $pdbId = $this->request->getPost('pdbId');
        
        $inputPath = null;
        $inputType = null;

        // --- VALIDAÇÃO DE UPLOAD ---
        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Verifica tamanho (opcional, já ajustamos no php.ini)
            if ($file->getSizeByUnit('mb') > 100) {
                return view('tools/input_page', ['error' => 'File too large (Max 100MB)']);
            }

            $newName = $file->getRandomName();
            $file->move(WRITEPATH . 'uploads', $newName);
            $inputPath = WRITEPATH . 'uploads/' . $newName;
            $inputType = 'file';

        } elseif (!empty($pdbId)) {
            // Lógica para PDB ID
            $pdbId = strtoupper(trim($pdbId));
            $inputType = 'pdb';
            
            // Baixa o arquivo do RCSB temporariamente
            $url = "https://files.rcsb.org/download/{$pdbId}.pdb";
            $content = @file_get_contents($url);
            
            if ($content) {
                $newName = $pdbId . '.pdb';
                // Salva na pasta uploads para o Python ler
                file_put_contents(WRITEPATH . 'uploads/' . $newName, $content);
                $inputPath = WRITEPATH . 'uploads/' . $newName;
            } else {
                return view('tools/input_page', ['error' => "Invalid PDB ID or RCSB unavailable: {$pdbId}"]);
            }
        }

        // Se não tiver arquivo, volta com erro
        if ($inputPath === null || !file_exists($inputPath)) {
            return view('tools/input_page', ['error' => 'Please upload a valid file or PDB ID.']);
        }

        // ---------------------------------------------------------
        // 2. EXECUTA O SCRIPT PYTHON
        // ---------------------------------------------------------
        
        // Caminho da pasta de scripts (na raiz do projeto)
        $scriptPath = ROOTPATH . 'scripts/run_analysis.py';
        
        // Monta o comando seguro
        // python3 /caminho/do/script.py /caminho/do/pdb.pdb
        $command = "python3 " . escapeshellarg($scriptPath) . " " . escapeshellarg($inputPath) . " 2>&1";
        
        // Executa
        $output = shell_exec($command);
        
        // Tenta ler o JSON retornado pelo Python
        $jsonResult = json_decode($output, true);

        // Verifica se o Python retornou erro ou falhou
        if ($jsonResult === null) {
            // Se não é JSON, algo quebrou no Python (ex: print de erro que não é json)
            log_message('error', 'Python Error Raw Output: ' . $output);
            return view('tools/input_page', ['error' => 'Calculation Error. Raw output: ' . $output]);
        }

        if (isset($jsonResult['error'])) {
            return view('tools/input_page', ['error' => 'Analysis Error: ' . $jsonResult['error']]);
        }

        // ---------------------------------------------------------
        // 3. PREPARA OS DADOS PARA A VIEW
        // ---------------------------------------------------------
        
        // Lê o conteúdo do PDB para o visualizador 3Dmol
        $pdbContent = file_get_contents($inputPath);

        // Carrega a View de Resultados com os dados REAIS do Python
        return view('tools/results', [
            'pdb_content'  => $pdbContent,
            'pdb_filename' => ($inputType == 'pdb') ? $pdbId : $file->getClientName(),
            'interactions' => $jsonResult // O JSON do Python vira a array $interactions
        ]);
    }
}