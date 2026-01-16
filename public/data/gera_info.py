import glob
entrada = "rnapedia_database.tsv"

with open(entrada) as f:
	linhas = f.readlines()

ref = {}
for linha in linhas:
	celulas = linha.split("\t")
	ref[celulas[0]] = linha

pasta = glob.glob("structures/*")

for i in pasta:
	print(i)
	try:
		nome = i[-8:]
		w=open(i+"/info.txt", "w")
		w.write(ref[nome])
		w.close()
	except:
		print("falha",i)	
