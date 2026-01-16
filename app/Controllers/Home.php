<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('home');
    }

    public function documentation(): string
    {
        return view('documentation');
    }

    public function download(): string
    {
        return view('download');
    }

    public function blast(): string
    {
        return view('blast');
    }

    public function explore(): string
    {
        return view('explore');
    }

    /**
     * Lê o arquivo ./data/structures/$id/pdb_remark_metadata.csv
     * e devolve um array associativo (coluna => valor) da primeira linha.
     */
    private function getMetadata(string $id): array
    {
        $path = "./data/structures/$id/pdb_remark_metadata.csv";

        if (!file_exists($path)) {
            // Se quiser, troque por log_message em vez de echo
            echo "Não foi possível abrir o arquivo de metadata: $path";
            return [];
        }

        $handle = fopen($path, 'r');
        if ($handle === false) {
            echo "Erro ao abrir o arquivo de metadata: $path";
            return [];
        }

        // primeira linha = header
        $header = fgetcsv($handle);
        if ($header === false) {
            fclose($handle);
            echo "Arquivo de metadata sem header: $path";
            return [];
        }

        // próxima linha = dados (assumindo uma única linha por estrutura)
        $dataRow = null;
        while (($row = fgetcsv($handle)) !== false) {
            // pula linhas vazias, se existirem
            $isEmpty = true;
            foreach ($row as $value) {
                if (trim((string) $value) !== '') {
                    $isEmpty = false;
                    break;
                }
            }
            if ($isEmpty) {
                continue;
            }

            $dataRow = $row;
            break;
        }

        fclose($handle);

        if ($dataRow === null) {
            echo "Arquivo de metadata não contém dados: $path";
            return [];
        }

        $meta = [];
        foreach ($header as $i => $colName) {
            $colName = trim((string) $colName);
            if ($colName === '') {
                continue;
            }
            $meta[$colName] = $dataRow[$i] ?? null;
        }

        return $meta;
    }

    /**
     * Mantém a ideia do $info antigo, mas agora preenchido a partir do metadata.
     * Usado pela view para: Name, Description, RNA length, Protein length, Number of contacts.
     */
    private function getInfo(string $id, array $meta): array
    {
        $info = [];

        // índice 0 você não usava, mas mantive o id por segurança
        $info[0] = $id;

        // Name -> TITLE da estrutura
        $info[1] = $meta['TITLE'] ?? $id;

        // Description -> descrição combinando proteínas / RNA / organismos
        $descParts = [];

        if (!empty($meta['protein_chain_description'])) {
            $descParts[] = trim($meta['protein_chain_description']);
        }
        if (!empty($meta['rna_chain_description'])) {
            $descParts[] = trim($meta['rna_chain_description']);
        }
        if (!empty($meta['protein_chain_organism'])) {
            $descParts[] = 'Protein: ' . trim($meta['protein_chain_organism']);
        }
        if (!empty($meta['rna_chain_organism'])) {
            $descParts[] = 'RNA: ' . trim($meta['rna_chain_organism']);
        }

        $info[2] = implode(' | ', $descParts);

        // RNA length
        $info[3] = $meta['rna_length'] ?? null;

        // Protein chain length
        $info[4] = $meta['protein_length'] ?? null;

        // Number of contacts protein-RNA
        $info[5] = $meta['total_contacts'] ?? null;

        return $info;
    }

    /**
     * Dados do RNA extraídos do pdb_remark_metadata.csv
     * Mantém as chaves usadas na view antiga (GC_content, A, C, G, U, seq, type)
     * e adiciona os novos campos que você pediu.
     */
    private function getRna(string $id, array $meta): array
    {
        $rna = [];

        // sequência
        $rna['seq'] = $meta['rna_sequence'] ?? '';

        // GC content (mantendo o nome antigo usado na view)
        $rna['GC_content'] = $meta['rna_GC_content_pct'] ?? null;

        // composição de bases (mantendo a lógica A|C|G|U)
        $rna['A'] = $meta['rna_base_A'] ?? null;
        $rna['C'] = $meta['rna_base_C'] ?? null;
        $rna['G'] = $meta['rna_base_G'] ?? null;
        $rna['U'] = $meta['rna_base_U'] ?? null;

        // tipo de RNA (rna_type)
        $rna['type'] = $meta['rna_type'] ?? null;

        // campos extras que você quer mostrar
        $rna['rna_chain_description'] = $meta['rna_chain_description'] ?? null;
        $rna['rna_chain_id']          = $meta['rna_chain_id'] ?? null;
        $rna['rna_chain_organism']    = $meta['rna_chain_organism'] ?? null;
        $rna['rna_length']            = $meta['rna_length'] ?? null;
        $rna['rna_modifications']     = $meta['rna_modifications'] ?? null;
        $rna['perc_rna_coberta_all']  = $meta['perc_rna_coberta_all'] ?? null;

        return $rna;
    }

    /**
     * Dados da proteína extraídos do pdb_remark_metadata.csv
     * Mantém as chaves antigas (molecular_weight, aromaticity, instability, isoelectric_point, seq)
     * e adiciona as novas informações.
     */
    private function getProtein(string $id, array $meta): array
    {
        $protein = [];

        // sequência
        $protein['seq'] = $meta['protein_sequence'] ?? '';

        // campos "clássicos" usados na interface
        $protein['molecular_weight']   = $meta['protein_molecular_weight'] ?? null;
        $protein['aromaticity']        = $meta['protein_aromaticity'] ?? null;
        $protein['instability']        = $meta['protein_instability_index'] ?? null;
        $protein['isoelectric_point']  = $meta['protein_isoelectric_point'] ?? null;

        // novos campos
        $protein['protein_chain_description']   = $meta['protein_chain_description'] ?? null;
        $protein['protein_chain_id']            = $meta['protein_chain_id'] ?? null;
        $protein['protein_chain_organism']      = $meta['protein_chain_organism'] ?? null;
        $protein['protein_hydrophobicity_avg']  = $meta['protein_hydrophobicity_avg'] ?? null;
        $protein['protein_ions_present']        = $meta['protein_ions_present'] ?? null;
        $protein['protein_ligands_present']     = $meta['protein_ligands_present'] ?? null;
        $protein['protein_length']              = $meta['protein_length'] ?? null;
        $protein['protein_uniprot_id']          = $meta['protein_uniprot_id'] ?? null;

        // total de contatos associado à cadeia de proteína
        $protein['total_contacts']              = $meta['total_contacts'] ?? null;
        $protein['pdbbind_v2020']               = $meta['pdbbind_v2020'] ?? null;

        return $protein;
    }

    /**
     * Dados de nível de complexo (estrutura completa)
     * com as colunas que você listou.
     */
    private function getComplex(string $id, array $meta): array
    {
        $complex = [];

        $complex['estrutura']          = $meta['estrutura'] ?? $id;
        $complex['DEPOSITION_DATE']    = $meta['DEPOSITION_DATE'] ?? null;
        $complex['Kd_nM']              = $meta['Kd_nM'] ?? null;
        $complex['METHOD']             = $meta['METHOD'] ?? null;
        $complex['PDB_ID']             = $meta['PDB_ID'] ?? substr($id, 0, 4);
        $complex['RESOLUTION']         = $meta['RESOLUTION'] ?? null;
        $complex['TITLE']              = $meta['TITLE'] ?? null;
        $complex['TOTAL_CHAINS']       = $meta['TOTAL_CHAINS'] ?? null;
        $complex['TOTAL_PROTEINS']     = $meta['TOTAL_PROTEINS'] ?? null;
        $complex['TOTAL_RNAS']         = $meta['TOTAL_RNAS'] ?? null;

        $complex['bsa_all_atoms']      = $meta['bsa_all_atoms'] ?? null;
        $complex['bsa_all_polar']      = $meta['bsa_all_polar'] ?? null;
        $complex['bsa_non_polar']      = $meta['bsa_non_polar'] ?? null;

        $complex['contacts_HB']        = $meta['contacts_HB'] ?? null;
        $complex['contacts_HY']        = $meta['contacts_HY'] ?? null;

        $complex['delta_G']            = $meta['delta_G'] ?? null;
        $complex['id_pronab']          = $meta['id_pronab'] ?? null;

        $complex['perc_rna_coberta_all'] = $meta['perc_rna_coberta_all'] ?? null;
        $complex['perc_prot_coberta_all'] = $meta['perc_prot_coberta_all'] ?? null;

        $complex['total_contacts']     = $meta['total_contacts'] ?? null;
        $complex['pdbbind_v2020']      = $meta['pdbbind_v2020'] ?? null;

        return $complex;
    }

    /**
     * Contacts continuam vindo do arquivo CSV como antes.
     */
    private function getContacts(string $id): array
    {
        $contacts = [];

        $url = "./data/structures/$id/{$id}_contacts.csv";

        $file_handle = fopen($url, 'r');
        if ($file_handle) {
            while (($line = fgets($file_handle)) !== false) {
                $contacts[] = explode(",", trim($line));
            }
            fclose($file_handle);
        } else {
            echo "Não foi possível abrir o arquivo de contatos: $url";
        }

        return $contacts;
    }

    /**
     * (Opcional, já deixando pronto)
     * Lê motifs_mapped.csv se você quiser usar depois para visualizar motivos na sequência.
     */
    private function getMotifs(string $id): array
    {
        $motifs = [];
        $path = "./data/structures/$id/motifs_mapped.csv";

        if (!file_exists($path)) {
            return $motifs;
        }

        $handle = fopen($path, 'r');
        if ($handle === false) {
            return $motifs;
        }

        $header = fgetcsv($handle);
        if ($header === false) {
            fclose($handle);
            return $motifs;
        }

        while (($row = fgetcsv($handle)) !== false) {
            $motifs[] = array_combine($header, $row);
        }

        fclose($handle);
        return $motifs;
    }

    /**
     * Página principal da entrada (complexo).
     */
    public function entry(string $id): string
    {
        $data = [];
        $data['id'] = $id;

        // código inexistente (mantendo sua regra antiga)
        if (strlen($id) != 8) {
            return view('404', $data);
        }

        // carrega metadata da estrutura
        $meta = $this->getMetadata($id);
        if (empty($meta)) {
            // se não encontrou metadata, devolve 404
            return view('404', $data);
        }

        // infos agregadas (mantendo compatibilidade com a view antiga)
        $data['info']     = $this->getInfo($id, $meta);

        // blocos separados
        $data['complex']  = $this->getComplex($id, $meta);
        $data['rna']      = $this->getRna($id, $meta);
        $data['protein']  = $this->getProtein($id, $meta);

        // contatos
        $data['contacts'] = $this->getContacts($id);

        // motivos mapeados (para a futura visualização na sequência de proteína)
        $data['motifs']   = $this->getMotifs($id);

        return view('entry', $data);
    }
}
