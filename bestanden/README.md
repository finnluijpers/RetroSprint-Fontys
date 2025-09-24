# Bestanden
- [Database Diagram](https://github.com/GildeOpleidingen/RetroSprint/blob/main/bestanden/Database_diagram.png)
- [Definition of Done](https://1drv.ms/w/c/4bebd6599a47e6df/Ee2vDkjOIG1LnziwFA7OILMBsOODRzbTQ6FcII89x0VlEA?e=AJt57f)
- [Wireframes](https://www.figma.com/design/831me7cDvPOjNd2z1SrEun/Wireframe-Retrosprint?node-id=0-1&t=u0flonMxnP1nez2o-1)
- [Userstories](https://github.com/GildeOpleidingen/RetroSprint/blob/main/bestanden/userstories.pdf)

## Database structuur
Het structuur is gebaseerd op dat studenten en docenten nog oude retrospectives en `teams` in kunnen zien. Dit is waarom er een `teams` tabel is. Als je alleen huidige retrospectives en teams wilt behouden, kan dit structuur worden veranderd door de `teams` tabel te verwijderen en door wat aanpassingen te maken.
### Pros
- Docenten en leerlingen kunnen oude retrospectives inzien.
- Gebruikers kunnen een eigen profielfoto uploaden. 
### Cons
- Is performance heavy, gebruiker icoons nemen opslag in en oude retrospectives en teams zijn dan ook nog aanwezig. 
