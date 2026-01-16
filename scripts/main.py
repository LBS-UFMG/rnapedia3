"""
Author: Rafael Lemos - rafaellemos42@gmail.com
Date: 12/08/2024
License: MIT License
"""

import os
from timeit import default_timer as timer
from concurrent.futures import ProcessPoolExecutor, as_completed
from psutil import Process

import parser
import argparser
import contacts

def main():
    """
    Main function for the script.
    """
    global_time_start = timer()
    
    file_list, core, output = argparser.cl_parse()
    
    if core is not None:  # Set specific core affinity
        Process(os.getpid()).cpu_affinity(core)
        print("Multicore mode selected.")
                     
        if len(core) == 1:
            print(f"Running on core {core[0]}.")
        elif core[-1] - core[0] == len(core) - 1:
            print(f"Running on cores {core[0]} to {core[-1]}\nTotal number of cores: {len(core)}.")
        else:
            print(f"Running on cores: {', '.join(map(str, core))}\nTotal number of cores: {len(core)}.")
    else:
        print("Running on single mode with no specific core.") 
               
    if output:
        if not os.path.exists(output):
            os.makedirs(output)
    else:
        output = None
    
    process_func = single if core is None else multi
    process_func(file_list, output, core)

    print(f"Total time elapsed: {(timer() - global_time_start):.3f}s\n")


def single(file_list, output, core=None):
    """
    Processes a list of files in single-core mode.
    """
    for file in file_list:
        try:
            result = process_file(file)
            process_result(result, output)
        except Exception as e:
            print(f"Error: {e}")


def multi(file_list, output, core):
    """
    Processes a list of files in multi-core mode using parallel processing.
    """
    with ProcessPoolExecutor(max_workers=len(core)) as executor:
        futures = {executor.submit(process_file, file): file for file in file_list}
        for future in as_completed(futures):
            try:
                process_result(future.result(), output)
            except Exception as e:
                print(f"Error: {e}")
            finally:
                del futures[future]


def process_file(file_path):
    """
    Processes a single file for contact detection.
    """
    start_time = timer()

    try:
        parsed_data = parser.parse_pdb(file_path) if file_path.endswith(".pdb") else parser.parse_cif(file_path)
        
        if parsed_data.true_count() > 10000:
            print(f"Skipping ID '{parsed_data.id}'. Size: {parsed_data.true_count()} residues")  
            return None

        contacts_list, luana_res, luana_atom, puton_res = contacts.contact_detection(parsed_data)
        process_time = timer() - start_time
        return parsed_data, contacts_list, process_time, luana_res, luana_atom, puton_res

    except Exception as e:
        print(f"Error processing {file_path}: {e}")
        return None


def process_result(result, output):
    """
    Handles the result of processing a file.
    """
    if result:
        protein, contacts_list, process_time, luana_res, luana_atom, puton_res = result
        output_data = (
            f"ID: {protein.id} | Protein Size: {protein.true_count():<7} | "
            f"Luana Atom: {luana_atom:<7} | Luana Res = {luana_res:<7} | "
            f"Puton = {puton_res:<7} | Time: {process_time:.3f}s"
        )
        print(output_data)
        
        if output:
            output_file = os.path.join(output,f"{protein.id}_contacts.csv")
            with open(output_file, "w") as f:
                f.write(contacts.show_contacts(contacts_list))


if __name__ == "__main__":
    main()
