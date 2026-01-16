import sys
import json
import os

# Tenta importar o leitor de PDB.
# IMPORTANTE: Você deve ter renomeado 'parser.py' para 'pdb_reader.py'
try:
    import pdb_reader 
except ImportError:
    # Se você ainda não renomeou, tenta usar 'parser' mesmo (mas é arriscado)
    try:
        import parser as pdb_reader
    except ImportError as e:
        print(json.dumps({"error": f"Erro grave de importação: {e}. Renomeie parser.py para pdb_reader.py"}))
        sys.exit(1)

import contacts

def main():
    # 1. Pega o caminho do arquivo enviado pelo PHP
    if len(sys.argv) < 2:
        print(json.dumps({"error": "Nenhum arquivo PDB foi recebido."}))
        sys.exit(1)

    file_path = sys.argv[1]

    try:
        # 2. Processa o PDB (Usando a função parse_pdb que vi no seu main.py)
        # Nota: O main.py verifica se é cif ou pdb. Vou manter simples para PDB por enquanto.
        if file_path.endswith(".cif"):
            parsed_data = pdb_reader.parse_cif(file_path)
        else:
            parsed_data = pdb_reader.parse_pdb(file_path)
        
        # 3. Verifica se a proteína é muito grande (Segurança para o servidor)
        # O seu main.py tinha esse limite de 10.000 resíduos
        if parsed_data.true_count() > 20000: # Aumentei um pouco para web
            print(json.dumps({"error": f"A estrutura é muito grande ({parsed_data.true_count()} resíduos). Limite web excedido."}))
            sys.exit(1)

        # 4. Calcula os contatos
        # O seu contacts.py retorna uma TUPLA: (lista_contatos, luana_res, luana_atom, puton_res)
        resultado = contacts.contact_detection(parsed_data)
        
        # Pegamos apenas a lista de contatos (o primeiro item da tupla)
        contacts_list = resultado[0]

        # 5. Converte os objetos Contact para Dicionário (Para virar JSON)
        output_json = []
        
        for c in contacts_list:
            # Mapeia os atributos da classe Contact (classes.py) para um dict simples
            output_json.append({
                "chain1": c.chain1,
                "res1_num": c.residue_num1,
                "res1_name": c.residue_name1,
                "atom1": c.atom1,
                
                "chain2": c.chain2,
                "res2_num": c.residue_num2,
                "res2_name": c.residue_name2,
                "atom2": c.atom2,
                
                "distance": float(c.distance), # Garante que é número
                "type": c.type
            })

        # 6. Imprime o JSON final
        print(json.dumps(output_json))

    except Exception as e:
        # Captura qualquer erro do Python e manda pro PHP
        print(json.dumps({"error": f"Erro no processamento Python: {str(e)}"}))

if __name__ == "__main__":
    main()
