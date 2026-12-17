from pathlib import Path
import re

fichiers = [
    Path("app/views/partials/header.php"),
    Path("app/views/partials/footer.php")
]

css = Path("public/assets/css/style.css")
styles = {}
numero = 1

for fichier in fichiers:
    contenu = fichier.read_text(encoding="utf-8")

    def remplacer(match):
        global numero

        style = match.group(1).strip()

        if style not in styles:
            styles[style] = "style-extrait-" + str(len(styles) + 1)

        classe = styles[style]

        return 'class="' + classe + '"'

    contenu = re.sub(r'\sstyle="([^"]*)"', remplacer, contenu)

    fichier.write_text(contenu, encoding="utf-8")

with css.open("a", encoding="utf-8") as f:
    f.write("\n\n/* Styles extraits du HTML */\n")

    for style, classe in styles.items():
        f.write("." + classe + "{" + style + "}\n")

print("Extraction terminée :", len(styles), "styles différents.")
