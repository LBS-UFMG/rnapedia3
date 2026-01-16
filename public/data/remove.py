import os
import shutil

def process_file(file_path, backup=True):
    """Lê o arquivo, remove o sétimo elemento de cada linha e salva as alterações."""
    try:
        # Criar backup antes da modificação
        if backup:
            backup_path = file_path + ".bak"
            shutil.copy(file_path, backup_path)
        
        with open(file_path, 'r', encoding='utf-8') as f:
            lines = f.readlines()

        modified_lines = []
        for line in lines:
            elements = line.strip().split('\t')  # Considerando separação por tabulação
            if len(elements) > 6:  # Verifica se há pelo menos 7 elementos
                del elements[6]  # Remove o sétimo elemento
            modified_lines.append('\t'.join(elements))
        
        with open(file_path, 'w', encoding='utf-8') as f:
            f.write('\n'.join(modified_lines) + '\n')

        print(f"Processado: {file_path}")

    except Exception as e:
        print(f"Erro ao processar {file_path}: {e}")

def process_directory(root_folder):
    """Percorre todas as subpastas e processa arquivos que começam com 'info_extra'."""
    for subdir, _, files in os.walk(root_folder):
        for file in files:
            if file.startswith("info_extra"):
                file_path = os.path.join(subdir, file)
                process_file(file_path)

if __name__ == "__main__":
    pasta_raiz = "/var/www/html/rnapedia2_5/public/data/structures"  # Modifique para o caminho desejado
    process_directory(pasta_raiz)
