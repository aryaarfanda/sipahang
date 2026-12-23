import base64
import io
import re
import zipfile
import xml.etree.ElementTree as ET


NS_MAIN = "http://schemas.openxmlformats.org/spreadsheetml/2006/main"
NS_REL = "http://schemas.openxmlformats.org/officeDocument/2006/relationships"
CELL_REF_RE = re.compile(r"^([A-Z]+)(\d+)$")


def _col_to_index(col_letters: str) -> int:
    idx = 0
    for ch in col_letters:
        idx = idx * 26 + (ord(ch) - ord("A") + 1)
    return idx - 1


def _read_shared_strings(zf: zipfile.ZipFile) -> list[str]:
    if "xl/sharedStrings.xml" not in zf.namelist():
        return []
    root = ET.fromstring(zf.read("xl/sharedStrings.xml"))
    strings = []
    for si in root.findall(f"{{{NS_MAIN}}}si"):
        # Handle rich text runs (<r><t>...</t></r>) and simple <t>
        parts = [t.text or "" for t in si.iter(f"{{{NS_MAIN}}}t")]
        strings.append("".join(parts))
    return strings


def _first_sheet_path(zf: zipfile.ZipFile) -> str:
    if "xl/workbook.xml" in zf.namelist() and "xl/_rels/workbook.xml.rels" in zf.namelist():
        wb_root = ET.fromstring(zf.read("xl/workbook.xml"))
        rels_root = ET.fromstring(zf.read("xl/_rels/workbook.xml.rels"))
        rel_map = {}
        for rel in rels_root:
            rid = rel.attrib.get("Id")
            target = rel.attrib.get("Target", "")
            if rid and target:
                target = target.lstrip("/")
                if not target.startswith("xl/"):
                    target = "xl/" + target
                rel_map[rid] = target
        sheets_el = wb_root.find(f"{{{NS_MAIN}}}sheets")
        if sheets_el is not None:
            first = sheets_el.find(f"{{{NS_MAIN}}}sheet")
            if first is not None:
                rid = first.attrib.get(f"{{{NS_REL}}}id")
                if rid and rid in rel_map and rel_map[rid] in zf.namelist():
                    return rel_map[rid]
    if "xl/worksheets/sheet1.xml" in zf.namelist():
        return "xl/worksheets/sheet1.xml"
    for name in sorted(zf.namelist()):
        if name.startswith("xl/worksheets/sheet") and name.endswith(".xml"):
            return name
    raise ValueError("Worksheet tidak ditemukan di dalam file XLSX.")


def parse_xlsx_base64(b64_content: str) -> dict:
    try:
        raw_bytes = base64.b64decode(b64_content, validate=True)
    except Exception as exc:
        raise ValueError("Isi file XLSX tidak valid (base64 error).") from exc

    if len(raw_bytes) > 6 * 1024 * 1024:
        raise ValueError("Ukuran file XLSX melebihi batas 6 MB.")

    try:
        zf = zipfile.ZipFile(io.BytesIO(raw_bytes), "r")
    except zipfile.BadZipFile as exc:
        raise ValueError("File bukan arsip XLSX yang valid.") from exc

    with zf:
        shared_strings = _read_shared_strings(zf)
        sheet_path = _first_sheet_path(zf)
        sheet_root = ET.fromstring(zf.read(sheet_path))
        sheet_data = sheet_root.find(f"{{{NS_MAIN}}}sheetData")
        if sheet_data is None:
            return {"sheet_path": sheet_path, "rows": []}

        parsed_rows: list[list[str]] = []
        max_col = 0
        for row_el in sheet_data.findall(f"{{{NS_MAIN}}}row"):
            row_cells: dict[int, str] = {}
            for c_el in row_el.findall(f"{{{NS_MAIN}}}c"):
                ref = c_el.attrib.get("r", "")
                m = CELL_REF_RE.match(ref)
                col_idx = _col_to_index(m.group(1)) if m else len(row_cells)
                c_type = c_el.attrib.get("t", "")

                value = ""
                if c_type == "inlineStr":
                    parts = [t.text or "" for t in c_el.iter(f"{{{NS_MAIN}}}t")]
                    value = "".join(parts)
                else:
                    v_el = c_el.find(f"{{{NS_MAIN}}}v")
                    if v_el is not None and v_el.text is not None:
                        if c_type == "s":
                            try:
                                value = shared_strings[int(v_el.text)]
                            except (ValueError, IndexError):
                                value = v_el.text
                        else:
                            value = v_el.text

                row_cells[col_idx] = value.strip()
                if col_idx + 1 > max_col:
                    max_col = col_idx + 1

            if row_cells:
                dense = [row_cells.get(i, "") for i in range(max_col)]
                parsed_rows.append(dense)

        # Normalize row lengths
        for r in parsed_rows:
            if len(r) < max_col:
                r.extend([""] * (max_col - len(r)))

        return {"sheet_path": sheet_path, "rows": parsed_rows}

