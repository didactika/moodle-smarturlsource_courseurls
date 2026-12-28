---
title: "Compatibilidad"
summary: "Las versiones de Moodle de cada línea de la extensión y cómo pasar de una a otra."
order: 50
---

| Moodle | Smart URL | Rama | Versiones publicadas |
|---|---|---|---|
| 4.5 a 5.2 | `1.0.2-m405` o posterior | `MOODLE_405_STABLE` | `X.Y.Z-m405` |
| 5.3 | `1.0.2-m503` o posterior | `main` | `X.Y.Z-m503` |

Las dos líneas tienen las mismas funciones.

## Pasar a Moodle 5.3

1. Haga una copia de seguridad de la base de datos.
2. Coloque el código de Moodle 5.3 con la versión `-m503` de Smart URL en `public/mod/smarturl`, y la versión `-m503` de la extensión en `public/mod/smarturl/catalogue/source/courseurls`.
3. Termine la actualización en **Administración del sitio** o con `php admin/cli/upgrade.php`.

Las actividades Smart URL conservan sus enlaces.
