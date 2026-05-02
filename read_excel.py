import sys
import csv

try:
    import openpyxl
except ImportError:
    import subprocess
    subprocess.check_call([sys.executable, "-m", "pip", "install", "openpyxl"])
    import openpyxl

wb = openpyxl.load_workbook("seo_checklist_CF edits.xlsx", data_only=True)
with open("output.txt", "w", encoding="utf-8") as f:
    for sheet in wb.sheetnames:
        f.write(f"--- Sheet: {sheet} ---\n")
        ws = wb[sheet]
        for row in ws.iter_rows(values_only=True):
            f.write(",".join([str(cell).replace('\n', ' ') if cell is not None else "" for cell in row]) + "\n")
