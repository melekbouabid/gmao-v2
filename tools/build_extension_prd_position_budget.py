from __future__ import annotations

from pathlib import Path
from textwrap import wrap

from docx import Document
from docx.enum.section import WD_SECTION
from docx.enum.table import WD_ALIGN_VERTICAL
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.oxml import OxmlElement
from docx.oxml.ns import qn
from docx.shared import Inches, Pt, RGBColor
from reportlab.lib import colors
from reportlab.lib.enums import TA_CENTER, TA_LEFT
from reportlab.lib.pagesizes import letter
from reportlab.lib.styles import ParagraphStyle, getSampleStyleSheet
from reportlab.lib.units import inch
from reportlab.platypus import (
    Flowable,
    KeepTogether,
    PageBreak,
    Paragraph,
    SimpleDocTemplate,
    Spacer,
    Table,
    TableStyle,
)


ROOT = Path(__file__).resolve().parents[1]
OUT = ROOT / "outputs"
DOCX_PATH = OUT / "Extension_PRD_Position_Budget_Installations_POC_v1.docx"
PDF_PATH = OUT / "Extension_PRD_Position_Budget_Installations_POC_v1.pdf"

BLUE = "1565C0"
DARK = "0D2B45"
LIGHT = "E8F1FB"
PALE = "F5F7FA"
GRID = "D8E2EE"
GREEN = "2E7D32"
YELLOW = "F9A825"
RED = "C62828"
GRAY = "5D6B7A"


def rl_color(hex_value: str):
    return colors.HexColor(hex_value if hex_value.startswith("#") else f"#{hex_value}")


META = [
    ("Projet", "Module Gestion des Installations - Extension POC"),
    ("Sujet", "Position tracking Google Maps + Budget tracking et export facture XLSX"),
    ("Version", "v1.0 - Extension PRD"),
    ("Statut", "Document de cadrage POC avant implementation"),
    ("Date", "25/06/2026"),
    ("Prepare pour", "Elyes Thabet, Ghayth Mabrouk, encadrants ST IET / Philips Healthcare"),
]


CONTENT = {
    "decision": (
        "Cette extension ajoute deux capacites dans chaque fiche Installation: "
        "la localisation operationnelle du site avec Google Maps, et le suivi budgetaire "
        "avec export Excel de type facture. Le cadrage reste POC: integration utile, "
        "demontrable et compatible avec la structure Laravel actuelle, sans transformer "
        "le module en ERP financier complet."
    ),
    "scope": [
        "Person A implemente le position tracking: adresse, coordonnees, carte, lien itineraire et validations de localisation.",
        "Person B implemente le budget tracking: regime de prise en charge, lignes de frais, totaux, penalites de delai, garantie/contrat renouvelable, export XLSX facture.",
        "Les deux fonctionnalites sont rattachees a l'entite parent Installation et doivent rester visibles depuis la fiche detail.",
        "Les donnees sensibles financieres suivent une visibilite plus stricte que les donnees operationnelles.",
    ],
    "out_of_scope": [
        "Pas de calcul Directions API obligatoire si la cle Google Maps n'a pas billing actif.",
        "Pas de paiement, comptabilite, workflow achat ou integration ERP dans le POC.",
        "Pas de synchronisation temps reel GPS des techniciens.",
        "Pas de copie brute de donnees XAMPP ou phpMyAdmin: toute donnee POC partagee doit passer par seed/snapshot SQL controle.",
    ],
}


STRUCTURE_ROWS = [
    ("Routes", "routes/web.php", "Routes dashboard, graph, calendrier, export installation, ressources CRUD."),
    ("Installation", "app/Http/Controllers/InstallationController.php", "Create/edit/show/export/calendar. Point naturel pour charger location et budget."),
    ("Dashboard", "app/Http/Controllers/DashboardController.php", "KPIs role-aware deja presents. Ajouter indicateurs localisation/budget selon role."),
    ("Export", "app/Services/ExcelExportService.php", "Export XLSX existant avec PhpSpreadsheet. A etendre pour facture budget, pas de CSV."),
    ("Modele parent", "app/Models/Installation.php", "Champs communs, planning, profil IRM/Cath, documents, equipements."),
    ("Equipement", "app/Models/Equipement.php", "Garantie existante: date_installation, date_debut_garantie, garantie. A normaliser pour statut sous contrat."),
    ("Documents", "app/Models/DocumentInstallation.php", "Reference DMS/fichier deja disponible. Peut servir de justificatif de depense."),
    ("Vues", "resources/views/installations/show.blade.php", "Fiche installation avec onglets. Ajouter Localisation et Budget."),
    ("Permissions", "app/Models/User.php + app/Policies/InstallationPolicy.php", "Roles admin, biomedical, manager. A enrichir pour finance/location."),
]


DATA_TABLES = [
    (
        "installation_locations",
        "Person A",
        "installation_id unique, adresse_site, ville, pays, latitude, longitude, google_place_id, geo_precision, mode_saisie, notes_acces, contact_site, last_geocoded_at",
        "One-to-one avec installations. Stocke le contexte cartographique et les infos d'acces utiles au terrain.",
    ),
    (
        "installation_budgets",
        "Person B",
        "installation_id unique, regime_prise_en_charge, devise, budget_prevu, total_frais, total_penalites, total_final, statut_validation, reference_contrat nullable, notes_finance",
        "Synthese budgetaire et regime financier: garantie ST IET/Philips ou contrat renouvelable client.",
    ),
    (
        "installation_expenses",
        "Person B",
        "installation_id, type_depense, date_depense, description, fournisseur, quantite, montant_unitaire, montant_total, tva, document_id nullable, created_by",
        "Lignes de frais justificatives: transport aller/retour, hotel, repas, pieces equipement, autres.",
    ),
    (
        "installation_contract_coverages",
        "Person B",
        "installation_id, equipement_id, garantie_active, date_fin_garantie, contrat_renouvelable, contrat_reference, client_partie, stiet_partie, statut_couverture",
        "Trace la prise en charge: sous garantie ST IET/Philips ou contrat renouvelable avec le client.",
    ),
    (
        "installation_time_penalties",
        "Person B",
        "installation_id unique, date_limite_contractuelle, jours_retard, penalite_par_jour, montant_penalite, payeur, raison_retard, applicable",
        "Contraintes de temps et penalites payees par ST IET si delai non tenu.",
    ),
    (
        "equipements - extension",
        "Person B",
        "date_fin_garantie, statut_couverture enum(garantie,contrat_renouvelable,hors_contrat), contrat_reference nullable",
        "Quand la garantie est achevee, l'equipement passe sous contrat renouvelable si une reference contrat client existe.",
    ),
]


COVERAGE_ROWS = [
    (
        "Cas 1 - Garantie active / installation en cours",
        "L'equipement ou l'installation est encore couvert par la garantie. ST IET / Philips prend en charge les couts d'installation.",
        "Les frais sont suivis pour controle interne, mais ne deviennent pas automatiquement facturables au client.",
        "Badge recommande: Sous garantie - prise en charge ST IET/Philips.",
    ),
    (
        "Cas 2 - Garantie terminee / contrat renouvelable",
        "La garantie est achevee. L'equipement est gere sous contrat renouvelable entre ST IET / Philips et le client.",
        "Les frais sont rattaches au contrat, exportables en facture ou recapitulatif contractuel selon les conditions du contrat.",
        "Badge recommande: Sous contrat renouvelable - reference contrat obligatoire.",
    ),
]


ROUTE_ROWS = [
    ("GET", "/installations/{installation}", "Afficher les nouveaux blocs Localisation et Budget dans la fiche detail."),
    ("GET/POST", "/installations/{installation}/location", "Editer ou enregistrer localisation, coordonnees et notes d'acces."),
    ("GET", "/installations/{installation}/route", "Ouvrir un lien Google Maps itineraire vers la destination. Directions API optionnelle."),
    ("GET", "/installations/{installation}/budget", "Afficher synthese budget, lignes de frais, penalites et garantie."),
    ("POST", "/installations/{installation}/expenses", "Ajouter une ligne de depense avec phase et type."),
    ("GET", "/installations/{installation}/budget/export", "Exporter une facture XLSX corporate avec totaux et details."),
]


PERMISSION_ROWS = [
    ("Action", "Admin", "Biomedical", "Manager"),
    ("Voir localisation", "Oui", "Oui", "Oui"),
    ("Modifier localisation", "Oui", "Oui", "Non"),
    ("Ouvrir itineraire", "Oui", "Oui", "Oui"),
    ("Ajouter depense", "Oui", "Oui", "Non"),
    ("Voir details financiers", "Oui", "Limite ou selon demo", "Oui"),
    ("Valider budget/facture", "Oui", "Non", "Oui"),
    ("Exporter facture XLSX", "Oui", "Non par defaut", "Oui"),
    ("Configurer penalite/contrat", "Oui", "Non", "Oui"),
]


WORK_SPLIT_ROWS = [
    (
        "Person A - Position tracking",
        "Creer InstallationLocation, migration, relation Installation::location, validation, carte dans fiche installation, lien itineraire Google Maps, tests feature.",
        "Une installation affiche son adresse et sa carte; l'itineraire ouvre Google Maps; absence de cle API degrade proprement vers un lien maps.",
    ),
    (
        "Person B - Budget tracking",
        "Creer Budget/Expense/Penalty/Coverage, formulaires frais, regime garantie ou contrat renouvelable, calculs totaux, export XLSX facture via PhpSpreadsheet.",
        "Une installation distingue garantie ST IET/Philips vs contrat client renouvelable, calcule total et penalite, exporte un vrai .xlsx.",
    ),
    (
        "Shared",
        "Aligner migrations apres git pull, permissions, seed/snapshot POC, dashboard cards, tests croises, documentation README/PRD.",
        "Les deux features coexistent dans la fiche installation sans casser graph, calendrier, documents ou exports existants.",
    ),
]


ACCEPTANCE = [
    "Une installation peut enregistrer une adresse, des coordonnees et une note d'acces sans casser create/edit existants.",
    "La fiche detail contient un onglet ou bloc Localisation coherent avec le style GMAO et un bouton Ouvrir dans Google Maps.",
    "Si GOOGLE_MAPS_API_KEY est absent, l'interface reste utilisable avec un lien externe Google Maps base sur adresse/coordonnees.",
    "Le budget identifie d'abord le regime de prise en charge: garantie active ST IET/Philips ou contrat client renouvelable apres garantie.",
    "Les types minimum sont transport aller, transport retour, hotel, repas, piece equipement et autre.",
    "Les frais logistiques et pieces sont des lignes justificatives, mais leur facturabilite depend du regime de prise en charge.",
    "Le total facture additionne les lignes, TVA optionnelle, penalites de retard et affiche l'ecart budget prevu vs reel selon le regime financier.",
    "L'export facture est un vrai fichier XLSX via PhpSpreadsheet, avec feuilles Synthese, Depenses, Temps/Penalite, Garantie/Contrat.",
    "Si actual_end_date depasse la date limite contractuelle, la penalite est calculee et visible uniquement pour les roles autorises.",
    "Quand la garantie est terminee, l'equipement affiche Sous contrat renouvelable si une reference contrat client existe, sinon Hors contrat / a verifier.",
    "Les tests couvrent stockage localisation, calcul budget, export XLSX, permission finance, et regression de l'export installation existant.",
]


def ensure_out() -> None:
    OUT.mkdir(exist_ok=True)


def set_cell_shading(cell, fill: str) -> None:
    tc_pr = cell._tc.get_or_add_tcPr()
    shd = OxmlElement("w:shd")
    shd.set(qn("w:fill"), fill)
    tc_pr.append(shd)


def set_cell_border(cell, color: str = GRID) -> None:
    tc = cell._tc
    tc_pr = tc.get_or_add_tcPr()
    borders = OxmlElement("w:tcBorders")
    for edge in ("top", "left", "bottom", "right"):
        tag = OxmlElement(f"w:{edge}")
        tag.set(qn("w:val"), "single")
        tag.set(qn("w:sz"), "4")
        tag.set(qn("w:space"), "0")
        tag.set(qn("w:color"), color)
        borders.append(tag)
    tc_pr.append(borders)


def style_doc(doc: Document) -> None:
    section = doc.sections[0]
    section.top_margin = Inches(0.75)
    section.bottom_margin = Inches(0.75)
    section.left_margin = Inches(0.8)
    section.right_margin = Inches(0.8)

    styles = doc.styles
    normal = styles["Normal"]
    normal.font.name = "Calibri"
    normal.font.size = Pt(10.5)
    normal.paragraph_format.space_after = Pt(6)
    normal.paragraph_format.line_spacing = 1.1

    for name, size, color, before, after in [
        ("Heading 1", 16, BLUE, 14, 7),
        ("Heading 2", 13, BLUE, 10, 5),
        ("Heading 3", 11.5, DARK, 8, 4),
    ]:
        st = styles[name]
        st.font.name = "Calibri"
        st.font.size = Pt(size)
        st.font.bold = True
        st.font.color.rgb = RGBColor.from_string(color)
        st.paragraph_format.space_before = Pt(before)
        st.paragraph_format.space_after = Pt(after)


def add_title(doc: Document) -> None:
    p = doc.add_paragraph()
    p.paragraph_format.space_after = Pt(4)
    r = p.add_run("EXTENSION PRD")
    r.bold = True
    r.font.size = Pt(24)
    r.font.color.rgb = RGBColor.from_string(DARK)

    p = doc.add_paragraph()
    p.paragraph_format.space_after = Pt(14)
    r = p.add_run("Position Tracking Google Maps + Budget Tracking et Export Facture XLSX")
    r.font.size = Pt(14)
    r.font.color.rgb = RGBColor.from_string(GRAY)

    table = doc.add_table(rows=0, cols=2)
    table.autofit = False
    table.columns[0].width = Inches(1.8)
    table.columns[1].width = Inches(4.7)
    for label, value in META:
        row = table.add_row()
        row.cells[0].text = label
        row.cells[1].text = value
        for idx, cell in enumerate(row.cells):
            cell.vertical_alignment = WD_ALIGN_VERTICAL.CENTER
            set_cell_border(cell)
            if idx == 0:
                set_cell_shading(cell, LIGHT)
                for run in cell.paragraphs[0].runs:
                    run.bold = True
                    run.font.color.rgb = RGBColor.from_string(DARK)
            else:
                set_cell_shading(cell, "FFFFFF")

    doc.add_paragraph()


def add_callout(doc: Document, title: str, text: str, color: str = LIGHT) -> None:
    table = doc.add_table(rows=1, cols=1)
    cell = table.cell(0, 0)
    set_cell_shading(cell, color)
    set_cell_border(cell, "C7D7E8")
    p = cell.paragraphs[0]
    p.paragraph_format.space_after = Pt(2)
    r = p.add_run(title)
    r.bold = True
    r.font.color.rgb = RGBColor.from_string(DARK)
    p.add_run("\n" + text)
    doc.add_paragraph()


def add_bullets(doc: Document, items: list[str]) -> None:
    for item in items:
        p = doc.add_paragraph(style="List Bullet")
        p.paragraph_format.space_after = Pt(3)
        p.add_run(item)


def add_table_docx(doc: Document, headers: list[str], rows: list[tuple[str, ...]], widths: list[float] | None = None) -> None:
    table = doc.add_table(rows=1, cols=len(headers))
    table.autofit = False
    if widths:
        for idx, width in enumerate(widths):
            table.columns[idx].width = Inches(width)

    hdr = table.rows[0].cells
    for i, header in enumerate(headers):
        hdr[i].text = header
        set_cell_shading(hdr[i], BLUE)
        set_cell_border(hdr[i], BLUE)
        hdr[i].vertical_alignment = WD_ALIGN_VERTICAL.CENTER
        for run in hdr[i].paragraphs[0].runs:
            run.bold = True
            run.font.color.rgb = RGBColor.from_string("FFFFFF")

    for ridx, row in enumerate(rows):
        cells = table.add_row().cells
        for cidx, value in enumerate(row):
            cells[cidx].text = value
            cells[cidx].vertical_alignment = WD_ALIGN_VERTICAL.TOP
            set_cell_border(cells[cidx])
            if ridx % 2 == 1:
                set_cell_shading(cells[cidx], PALE)
    doc.add_paragraph()


def add_numbered(doc: Document, items: list[str]) -> None:
    for item in items:
        p = doc.add_paragraph(style="List Number")
        p.paragraph_format.space_after = Pt(3)
        p.add_run(item)


def build_docx() -> None:
    doc = Document()
    style_doc(doc)
    add_title(doc)

    add_callout(doc, "Decision de cadrage", CONTENT["decision"])

    doc.add_heading("1. Objectif et perimetre", level=1)
    doc.add_paragraph(
        "Le module actuel gere deja les installations, profils IRM/Catheterisme, documents, equipements, calendrier, dashboard et export XLSX. "
        "Cette extension doit donc s'integrer dans la fiche Installation existante au lieu de creer un module parallele."
    )
    doc.add_heading("Inclus", level=2)
    add_bullets(doc, CONTENT["scope"])
    doc.add_heading("Exclus du POC", level=2)
    add_bullets(doc, CONTENT["out_of_scope"])

    doc.add_heading("2. Lecture critique de la structure actuelle", level=1)
    doc.add_paragraph(
        "La structure Laravel est suffisante pour une extension propre. Les points d'integration principaux sont les suivants."
    )
    add_table_docx(doc, ["Zone", "Fichier actuel", "Impact pour l'extension"], STRUCTURE_ROWS, [1.25, 2.25, 3.0])

    doc.add_heading("3. Feature A - Position tracking Google Maps", level=1)
    doc.add_paragraph(
        "Chaque installation doit pouvoir porter sa localisation site/salle: adresse, coordonnees, precision de geocodage et notes d'acces. "
        "Le but est la preparation de l'installation, pas le suivi GPS du technicien."
    )
    add_callout(
        doc,
        "Decision technique",
        "Creer une table one-to-one installation_locations plutot que surcharger installations. Cela evite de melanger identite installation, planning, et geolocalisation.",
        "EEF6EA",
    )
    doc.add_heading("Comportement attendu", level=2)
    add_bullets(
        doc,
        [
            "Afficher un bloc Localisation dans la fiche installation avec carte, adresse, coordonnees et notes d'acces.",
            "Ajouter un formulaire simple dans create/edit ou un sous-formulaire dedie pour saisir adresse et coordonnees.",
            "Utiliser GOOGLE_MAPS_API_KEY depuis .env et config/services.php, jamais en dur dans le code.",
            "Si la cle API est absente, afficher une vue degradee avec lien Google Maps externe.",
            "Le bouton Itineraire ouvre Google Maps avec destination. Le calcul Directions API reste optionnel car il exige billing/quota.",
        ],
    )
    doc.add_heading("API et UX recommandees", level=2)
    add_bullets(
        doc,
        [
            "Geocoding: adresse vers latitude/longitude si API active.",
            "Map display: Google Maps JavaScript API ou iframe Maps selon niveau POC.",
            "Route POC gratuite: https://www.google.com/maps/dir/?api=1&destination=lat,lng.",
            "Route avancee: Directions API pour distance/duree estimee, seulement si compte Google Cloud billing valide.",
        ],
    )

    doc.add_heading("4. Feature B - Budget tracking + export facture XLSX", level=1)
    doc.add_paragraph(
        "Le suivi budgetaire ne doit pas seulement classer les frais par moment. Il doit surtout identifier le regime de prise en charge de l'installation: "
        "soit l'equipement est encore sous garantie et ST IET / Philips prend en charge les couts, soit la garantie est terminee et les couts dependent d'un "
        "contrat renouvelable entre ST IET / Philips et le client. Les lignes de transport, hotel, repas et pieces restent utiles comme justificatifs et details "
        "de calcul. L'existant contient deja ExcelExportService: il faut l'etendre ou ajouter un service voisin base sur PhpSpreadsheet."
    )
    add_callout(
        doc,
        "Decision technique",
        "L'export doit rester un vrai fichier .xlsx. Aucun fallback CSV. Le format facture doit etre genere via PhpSpreadsheet comme l'export installation actuel.",
        "FFF7E0",
    )
    doc.add_heading("Types de depenses minimum", level=2)
    add_bullets(
        doc,
        [
            "Transport aller",
            "Transport retour",
            "Hotel",
            "Repas",
            "Piece equipement",
            "Autre frais justifie",
        ],
    )
    doc.add_heading("Regime de prise en charge", level=2)
    add_table_docx(doc, ["Cas", "Regle metier", "Impact budget/facture", "Affichage recommande"], COVERAGE_ROWS, [1.65, 2.0, 1.7, 1.15])
    doc.add_paragraph(
        "Les notions pre-installation, au cours de l'installation et post-installation restent utilisables comme contexte operationnel si besoin, "
        "mais elles ne doivent pas piloter la responsabilite financiere. La responsabilite financiere vient d'abord de la garantie ou du contrat renouvelable."
    )
    doc.add_heading("Penalites de temps et garantie", level=2)
    add_bullets(
        doc,
        [
            "Comparer planned_end_date ou date_limite_contractuelle avec actual_end_date.",
            "Si le delai n'est pas tenu, calculer jours_retard x penalite_par_jour. Payeur par defaut: ST IET.",
            "Utiliser les champs existants d'equipement comme base garantie, mais ajouter date_fin_garantie, statut_couverture et reference_contrat.",
            "Quand la garantie est achevee: statut_couverture devient contrat_renouvelable si contrat_reference existe; sinon hors_contrat ou a_verifier.",
        ],
    )

    doc.add_heading("5. Modele de donnees cible", level=1)
    add_table_docx(doc, ["Table / extension", "Owner", "Champs principaux", "Role"], DATA_TABLES, [1.35, 0.9, 2.85, 1.4])

    doc.add_heading("6. Routes, controleurs et services proposes", level=1)
    add_table_docx(doc, ["Methode", "Route", "Responsabilite"], ROUTE_ROWS, [0.85, 2.25, 3.4])
    doc.add_paragraph("Nouveaux fichiers recommandes:")
    add_bullets(
        doc,
        [
            "app/Models/InstallationLocation.php",
            "app/Models/InstallationBudget.php",
            "app/Models/InstallationExpense.php",
            "app/Models/InstallationTimePenalty.php",
            "app/Http/Controllers/InstallationLocationController.php",
            "app/Http/Controllers/InstallationBudgetController.php",
            "app/Services/InstallationBudgetService.php",
            "app/Services/InstallationInvoiceExportService.php ou extension d'ExcelExportService",
        ],
    )

    doc.add_heading("7. UI/UX dans la fiche Installation", level=1)
    add_bullets(
        doc,
        [
            "Ajouter deux onglets ou deux blocs clairs: Localisation et Budget.",
            "Localisation: carte, adresse, coordonnees, notes d'acces, bouton Ouvrir itineraire.",
            "Budget: badge regime de prise en charge, cartes KPI budget prevu, frais reels, penalite, total facture; table des frais filtrable par type.",
            "Ne pas afficher les montants financiers complets au technicien biomedical si la matrice de permission le limite.",
            "Le style doit reprendre gmao.css: cartes sobres, boutons avec icones, tables corporate, pas de rupture graphique.",
        ],
    )

    doc.add_heading("8. Permissions", level=1)
    doc.add_paragraph(
        "Le precedent travail sur les roles doit etre respecte. La localisation est operationnelle; le budget est financier et necessite une restriction plus stricte."
    )
    add_table_docx(doc, list(PERMISSION_ROWS[0]), PERMISSION_ROWS[1:], [2.35, 1.15, 1.5, 1.15])

    doc.add_heading("9. Split de travail", level=1)
    add_table_docx(doc, ["Lot", "Responsabilites", "Definition of Done"], WORK_SPLIT_ROWS, [1.55, 2.7, 2.25])

    doc.add_heading("10. Plan d'implementation conseille", level=1)
    add_numbered(
        doc,
        [
            "Les deux personnes font git pull --ff-only et verifient l'etat des migrations avant de creer de nouveaux fichiers.",
            "Person A cree la migration location, modele, relation, formulaire et tests de localisation.",
            "Person B cree les migrations budget/expense/penalty, service de calcul et export XLSX.",
            "Integrer les deux blocs dans show.blade.php sans modifier le comportement IRM/Cath existant.",
            "Ajouter les nouvelles permissions dans InstallationPolicy ou dans des methodes User dediees.",
            "Mettre a jour README et un petit seed/snapshot POC si des donnees de demo sont necessaires.",
            "Executer tests unitaires/feature et verifier manuellement create/show/export.",
        ],
    )

    doc.add_heading("11. Critieres d'acceptation", level=1)
    add_bullets(doc, ACCEPTANCE)

    doc.add_heading("12. Risques et decisions ouvertes", level=1)
    add_bullets(
        doc,
        [
            "Google Maps API peut necessiter une cle avec restrictions domaine/IP et facturation selon services actives.",
            "Le calcul d'itineraire peut rester un lien externe pour le POC afin d'eviter dependance billing.",
            "Le sens exact du contrat renouvelable apres garantie doit etre confirme: reference obligatoire, conditions facturees, date de renouvellement.",
            "Les regles TVA/devise doivent etre validees avant toute facture utilisee hors demo.",
            "Les donnees financieres doivent rester testables sans exposer les montants a tous les roles.",
        ],
    )

    section = doc.add_section(WD_SECTION.CONTINUOUS)
    footer = section.footer.paragraphs[0]
    footer.alignment = WD_ALIGN_PARAGRAPH.CENTER
    run = footer.add_run("Module Gestion des Installations - Extension Position & Budget - POC v1.0")
    run.font.size = Pt(8)
    run.font.color.rgb = RGBColor.from_string(GRAY)

    doc.save(DOCX_PATH)


class FeatureFlow(Flowable):
    def __init__(self):
        super().__init__()
        self.width = 6.5 * inch
        self.height = 2.0 * inch

    def draw(self):
        c = self.canv
        c.setLineWidth(1)

        boxes = [
            (0.15 * inch, 1.1 * inch, 1.55 * inch, 0.48 * inch, "Installation"),
            (2.1 * inch, 1.1 * inch, 1.55 * inch, 0.48 * inch, "Localisation"),
            (4.05 * inch, 1.1 * inch, 1.9 * inch, 0.48 * inch, "Carte / itineraire"),
            (2.1 * inch, 0.25 * inch, 1.55 * inch, 0.48 * inch, "Budget"),
            (4.05 * inch, 0.25 * inch, 1.9 * inch, 0.48 * inch, "Facture XLSX"),
        ]

        for x, y, w, h, label in boxes:
            c.setFillColor(colors.HexColor("#E8F1FB") if label != "Budget" else colors.HexColor("#FFF7E0"))
            c.setStrokeColor(colors.HexColor("#1565C0"))
            c.roundRect(x, y, w, h, 8, fill=1, stroke=1)
            c.setFillColor(colors.HexColor("#0D2B45"))
            c.setFont("Helvetica-Bold", 9)
            c.drawCentredString(x + w / 2, y + h / 2 - 3, label)

        c.setStrokeColor(colors.HexColor("#5D6B7A"))
        c.line(1.7 * inch, 1.34 * inch, 2.1 * inch, 1.34 * inch)
        c.line(3.65 * inch, 1.34 * inch, 4.05 * inch, 1.34 * inch)
        c.line(1.7 * inch, 1.2 * inch, 2.1 * inch, 0.5 * inch)
        c.line(3.65 * inch, 0.49 * inch, 4.05 * inch, 0.49 * inch)


def p(text: str, style):
    return Paragraph(text, style)


def table_pdf(headers, rows, col_widths):
    data = [[Paragraph(f"<b>{h}</b>", PDF_STYLES["table_header"]) for h in headers]]
    for row in rows:
        data.append([Paragraph(str(cell), PDF_STYLES["table_cell"]) for cell in row])
    t = Table(data, colWidths=[w * inch for w in col_widths], repeatRows=1)
    t.setStyle(
        TableStyle(
            [
                ("BACKGROUND", (0, 0), (-1, 0), rl_color(BLUE)),
                ("TEXTCOLOR", (0, 0), (-1, 0), colors.white),
                ("GRID", (0, 0), (-1, -1), 0.4, rl_color(GRID)),
                ("VALIGN", (0, 0), (-1, -1), "TOP"),
                ("ROWBACKGROUNDS", (0, 1), (-1, -1), [colors.white, rl_color(PALE)]),
                ("LEFTPADDING", (0, 0), (-1, -1), 6),
                ("RIGHTPADDING", (0, 0), (-1, -1), 6),
                ("TOPPADDING", (0, 0), (-1, -1), 5),
                ("BOTTOMPADDING", (0, 0), (-1, -1), 5),
            ]
        )
    )
    return t


def bullet_pdf(items):
    flows = []
    for item in items:
        flows.append(Paragraph("- " + item, PDF_STYLES["body"]))
    return flows


def callout_pdf(title: str, text: str, fill=LIGHT):
    t = Table(
        [[Paragraph(f"<b>{title}</b><br/>{text}", PDF_STYLES["callout"])]],
        colWidths=[6.5 * inch],
    )
    t.setStyle(
        TableStyle(
            [
                ("BACKGROUND", (0, 0), (-1, -1), rl_color(fill)),
                ("BOX", (0, 0), (-1, -1), 0.5, rl_color("#C7D7E8")),
                ("LEFTPADDING", (0, 0), (-1, -1), 8),
                ("RIGHTPADDING", (0, 0), (-1, -1), 8),
                ("TOPPADDING", (0, 0), (-1, -1), 7),
                ("BOTTOMPADDING", (0, 0), (-1, -1), 7),
            ]
        )
    )
    return t


def footer(canvas, doc):
    canvas.saveState()
    canvas.setFont("Helvetica", 8)
    canvas.setFillColor(rl_color(GRAY))
    canvas.drawString(0.75 * inch, 0.45 * inch, "Extension PRD - Position & Budget - Module Gestion des Installations")
    canvas.drawRightString(7.75 * inch, 0.45 * inch, f"Page {doc.page}")
    canvas.restoreState()


styles = getSampleStyleSheet()
PDF_STYLES = {
    "title": ParagraphStyle("title", parent=styles["Title"], fontName="Helvetica-Bold", fontSize=22, leading=26, textColor=rl_color(DARK), alignment=TA_LEFT, spaceAfter=4),
    "subtitle": ParagraphStyle("subtitle", parent=styles["Normal"], fontName="Helvetica", fontSize=12, leading=15, textColor=rl_color(GRAY), spaceAfter=12),
    "h1": ParagraphStyle("h1", parent=styles["Heading1"], fontName="Helvetica-Bold", fontSize=15, leading=18, textColor=rl_color(BLUE), spaceBefore=12, spaceAfter=6),
    "h2": ParagraphStyle("h2", parent=styles["Heading2"], fontName="Helvetica-Bold", fontSize=12, leading=15, textColor=rl_color(BLUE), spaceBefore=8, spaceAfter=4),
    "body": ParagraphStyle("body", parent=styles["BodyText"], fontName="Helvetica", fontSize=9.3, leading=12, textColor=rl_color("#222222"), spaceAfter=4),
    "small": ParagraphStyle("small", parent=styles["BodyText"], fontName="Helvetica", fontSize=8.2, leading=10, textColor=rl_color("#333333")),
    "table_header": ParagraphStyle("table_header", parent=styles["BodyText"], fontName="Helvetica-Bold", fontSize=8.2, leading=10, textColor=colors.white, alignment=TA_CENTER),
    "table_cell": ParagraphStyle("table_cell", parent=styles["BodyText"], fontName="Helvetica", fontSize=7.6, leading=9.4, textColor=rl_color("#222222")),
    "callout": ParagraphStyle("callout", parent=styles["BodyText"], fontName="Helvetica", fontSize=9, leading=12, textColor=rl_color(DARK)),
}


def build_pdf() -> None:
    doc = SimpleDocTemplate(
        str(PDF_PATH),
        pagesize=letter,
        rightMargin=0.75 * inch,
        leftMargin=0.75 * inch,
        topMargin=0.72 * inch,
        bottomMargin=0.7 * inch,
    )
    story = []

    story.append(p("EXTENSION PRD", PDF_STYLES["title"]))
    story.append(p("Position Tracking Google Maps + Budget Tracking et Export Facture XLSX", PDF_STYLES["subtitle"]))
    story.append(table_pdf(["Champ", "Valeur"], META, [1.45, 5.05]))
    story.append(Spacer(1, 10))
    story.append(callout_pdf("Decision de cadrage", CONTENT["decision"]))
    story.append(Spacer(1, 8))
    story.append(FeatureFlow())

    story.append(p("1. Objectif et perimetre", PDF_STYLES["h1"]))
    story.append(p("Le module actuel gere deja les installations, profils IRM/Catheterisme, documents, equipements, calendrier, dashboard et export XLSX. Cette extension doit s'integrer dans la fiche Installation existante au lieu de creer un module parallele.", PDF_STYLES["body"]))
    story.append(p("Inclus", PDF_STYLES["h2"]))
    story.extend(bullet_pdf(CONTENT["scope"]))
    story.append(p("Exclus du POC", PDF_STYLES["h2"]))
    story.extend(bullet_pdf(CONTENT["out_of_scope"]))

    story.append(p("2. Lecture critique de la structure actuelle", PDF_STYLES["h1"]))
    story.append(table_pdf(["Zone", "Fichier actuel", "Impact pour l'extension"], STRUCTURE_ROWS, [1.05, 2.15, 3.3]))

    story.append(p("3. Feature A - Position tracking Google Maps", PDF_STYLES["h1"]))
    story.append(p("Chaque installation doit pouvoir porter sa localisation site/salle: adresse, coordonnees, precision de geocodage et notes d'acces. Le but est la preparation de l'installation, pas le suivi GPS du technicien.", PDF_STYLES["body"]))
    story.append(callout_pdf("Decision technique", "Creer une table one-to-one installation_locations plutot que surcharger installations. Cela evite de melanger identite installation, planning, et geolocalisation.", "EEF6EA"))
    story.append(p("Comportement attendu", PDF_STYLES["h2"]))
    story.extend(bullet_pdf([
        "Afficher un bloc Localisation dans la fiche installation avec carte, adresse, coordonnees et notes d'acces.",
        "Ajouter un formulaire simple dans create/edit ou un sous-formulaire dedie pour saisir adresse et coordonnees.",
        "Utiliser GOOGLE_MAPS_API_KEY depuis .env et config/services.php, jamais en dur dans le code.",
        "Si la cle API est absente, afficher une vue degradee avec lien Google Maps externe.",
        "Le bouton Itineraire ouvre Google Maps avec destination. Le calcul Directions API reste optionnel car il exige billing/quota.",
    ]))
    story.append(p("API et UX recommandees", PDF_STYLES["h2"]))
    story.extend(bullet_pdf([
        "Geocoding: adresse vers latitude/longitude si API active.",
        "Map display: Google Maps JavaScript API ou iframe Maps selon niveau POC.",
        "Route POC gratuite: https://www.google.com/maps/dir/?api=1&destination=lat,lng.",
        "Route avancee: Directions API pour distance/duree estimee, seulement si compte Google Cloud billing valide.",
    ]))

    story.append(p("4. Feature B - Budget tracking + export facture XLSX", PDF_STYLES["h1"]))
    story.append(p("Le suivi budgetaire ne doit pas seulement classer les frais par moment. Il doit surtout identifier le regime de prise en charge de l'installation: soit l'equipement est encore sous garantie et ST IET / Philips prend en charge les couts, soit la garantie est terminee et les couts dependent d'un contrat renouvelable entre ST IET / Philips et le client. Les lignes de transport, hotel, repas et pieces restent utiles comme justificatifs et details de calcul. L'existant contient deja ExcelExportService: il faut l'etendre ou ajouter un service voisin base sur PhpSpreadsheet.", PDF_STYLES["body"]))
    story.append(callout_pdf("Decision technique", "L'export doit rester un vrai fichier .xlsx. Aucun fallback CSV. Le format facture doit etre genere via PhpSpreadsheet comme l'export installation actuel.", "FFF7E0"))
    story.append(p("Types de depenses minimum", PDF_STYLES["h2"]))
    story.extend(bullet_pdf(["Transport aller", "Transport retour", "Hotel", "Repas", "Piece equipement", "Autre frais justifie"]))
    story.append(p("Regime de prise en charge", PDF_STYLES["h2"]))
    story.append(table_pdf(["Cas", "Regle metier", "Impact budget/facture", "Affichage recommande"], COVERAGE_ROWS, [1.45, 1.95, 1.95, 1.15]))
    story.append(p("Les notions pre-installation, au cours de l'installation et post-installation restent utilisables comme contexte operationnel si besoin, mais elles ne doivent pas piloter la responsabilite financiere. La responsabilite financiere vient d'abord de la garantie ou du contrat renouvelable.", PDF_STYLES["body"]))
    story.append(p("Penalites de temps et garantie", PDF_STYLES["h2"]))
    story.extend(bullet_pdf([
        "Comparer planned_end_date ou date_limite_contractuelle avec actual_end_date.",
        "Si le delai n'est pas tenu, calculer jours_retard x penalite_par_jour. Payeur par defaut: ST IET.",
        "Utiliser les champs existants d'equipement comme base garantie, mais ajouter date_fin_garantie, statut_couverture et reference_contrat.",
        "Quand la garantie est achevee: statut_couverture devient contrat_renouvelable si contrat_reference existe; sinon hors_contrat ou a_verifier.",
    ]))

    story.append(p("5. Modele de donnees cible", PDF_STYLES["h1"]))
    story.append(table_pdf(["Table / extension", "Owner", "Champs principaux", "Role"], DATA_TABLES, [1.2, 0.75, 2.95, 1.6]))

    story.append(p("6. Routes, controleurs et services proposes", PDF_STYLES["h1"]))
    story.append(table_pdf(["Methode", "Route", "Responsabilite"], ROUTE_ROWS, [0.75, 2.2, 3.55]))
    story.append(p("Nouveaux fichiers recommandes", PDF_STYLES["h2"]))
    story.extend(bullet_pdf([
        "app/Models/InstallationLocation.php",
        "app/Models/InstallationBudget.php",
        "app/Models/InstallationExpense.php",
        "app/Models/InstallationTimePenalty.php",
        "app/Http/Controllers/InstallationLocationController.php",
        "app/Http/Controllers/InstallationBudgetController.php",
        "app/Services/InstallationBudgetService.php",
        "app/Services/InstallationInvoiceExportService.php ou extension d'ExcelExportService",
    ]))

    story.append(p("7. UI/UX dans la fiche Installation", PDF_STYLES["h1"]))
    story.extend(bullet_pdf([
        "Ajouter deux onglets ou deux blocs clairs: Localisation et Budget.",
        "Localisation: carte, adresse, coordonnees, notes d'acces, bouton Ouvrir itineraire.",
        "Budget: badge regime de prise en charge, cartes KPI budget prevu, frais reels, penalite, total facture; table des frais filtrable par type.",
        "Ne pas afficher les montants financiers complets au technicien biomedical si la matrice de permission le limite.",
        "Le style doit reprendre gmao.css: cartes sobres, boutons avec icones, tables corporate, pas de rupture graphique.",
    ]))
    story.append(p("8. Permissions", PDF_STYLES["h1"]))
    story.append(p("Le precedent travail sur les roles doit etre respecte. La localisation est operationnelle; le budget est financier et necessite une restriction plus stricte.", PDF_STYLES["body"]))
    story.append(table_pdf(list(PERMISSION_ROWS[0]), PERMISSION_ROWS[1:], [2.35, 1.1, 1.5, 1.1]))

    story.append(p("9. Split de travail", PDF_STYLES["h1"]))
    story.append(table_pdf(["Lot", "Responsabilites", "Definition of Done"], WORK_SPLIT_ROWS, [1.45, 2.9, 2.15]))

    story.append(PageBreak())
    story.append(p("10. Plan d'implementation conseille", PDF_STYLES["h1"]))
    for idx, item in enumerate([
        "Les deux personnes font git pull --ff-only et verifient l'etat des migrations avant de creer de nouveaux fichiers.",
        "Person A cree la migration location, modele, relation, formulaire et tests de localisation.",
        "Person B cree les migrations budget/expense/penalty, service de calcul et export XLSX.",
        "Integrer les deux blocs dans show.blade.php sans modifier le comportement IRM/Cath existant.",
        "Ajouter les nouvelles permissions dans InstallationPolicy ou dans des methodes User dediees.",
        "Mettre a jour README et un petit seed/snapshot POC si des donnees de demo sont necessaires.",
        "Executer tests unitaires/feature et verifier manuellement create/show/export.",
    ], 1):
        story.append(p(f"{idx}. {item}", PDF_STYLES["body"]))

    story.append(p("11. Critieres d'acceptation", PDF_STYLES["h1"]))
    story.extend(bullet_pdf(ACCEPTANCE))

    story.append(p("12. Risques et decisions ouvertes", PDF_STYLES["h1"]))
    story.extend(bullet_pdf([
        "Google Maps API peut necessiter une cle avec restrictions domaine/IP et facturation selon services actives.",
        "Le calcul d'itineraire peut rester un lien externe pour le POC afin d'eviter dependance billing.",
        "Le sens exact du contrat renouvelable apres garantie doit etre confirme: reference obligatoire, conditions facturees, date de renouvellement.",
        "Les regles TVA/devise doivent etre validees avant toute facture utilisee hors demo.",
        "Les donnees financieres doivent rester testables sans exposer les montants a tous les roles.",
    ]))

    doc.build(story, onFirstPage=footer, onLaterPages=footer)


def main() -> None:
    ensure_out()
    build_docx()
    build_pdf()
    print(DOCX_PATH)
    print(PDF_PATH)


if __name__ == "__main__":
    main()
