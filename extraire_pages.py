from pathlib import Path
import re

pages = ["index.html", "products.html", "single-product.html"]

dossier_source = Path("template/version-A")
dossier_sortie = Path("template/version-A-converted")
fichier_css = Path("public/assets/css/style.css")

dossier_sortie.mkdir(exist_ok=True)

styles = {}
blocs_css = []

for nom in pages:
    contenu = (dossier_source / nom).read_text(encoding="utf-8")

    # Extraire les blocs <style>
    blocs = re.findall(r"<style[^>]*>(.*?)</style>", contenu, re.DOTALL)
    blocs_css.extend(blocs)
    contenu = re.sub(r"<style[^>]*>.*?</style>", "", contenu, flags=re.DOTALL)

    # Déplacer les styles intégrés dans des classes CSS
    def remplacer_tag(match):
        tag = match.group(0)
        resultat = re.search(r'\sstyle="([^"]*)"', tag)

        if resultat is None:
            return tag

        style = resultat.group(1).strip()

        if style not in styles:
            styles[style] = "page-style-" + str(len(styles) + 1)

        classe = styles[style]

        tag = re.sub(r'\sstyle="[^"]*"', "", tag)

        classe_existante = re.search(r'\sclass="([^"]*)"', tag)

        if classe_existante:
            ancienne = classe_existante.group(1)
            tag = tag.replace(
                classe_existante.group(0),
                ' class="' + ancienne + " " + classe + '"',
                1
            )
        else:
            tag = tag[:-1] + ' class="' + classe + '">'

        return tag

    contenu = re.sub(r"<[^>]+>", remplacer_tag, contenu)

    (dossier_sortie / nom).write_text(contenu, encoding="utf-8")

# Ajouter les styles au fichier CSS
with fichier_css.open("a", encoding="utf-8") as fichier:
    fichier.write("\n\n/* Styles des trois pages du template */\n")

    for bloc in blocs_css:
        fichier.write("\n" + bloc + "\n")

    for style, classe in styles.items():
        fichier.write("\n." + classe + "{" + style + "}\n")

print("Extraction terminée !")
print("Styles intégrés extraits :", len(styles))
print("Blocs CSS extraits :", len(blocs_css))
print("Copies créées dans :", dossier_sortie)
