---
title: "Instalación"
summary: "Requisitos, y cómo instalar, actualizar y quitar la extensión."
order: 10
---

Esta página es para quien administra el sitio.

## Requisitos

- Moodle 4.5 a 5.2, con la versión de PHP que pida su versión de Moodle. Moodle 5.3 tiene una línea propia con las mismas funciones.
- [Smart URL](https://docs.didactika.org/es/plugins/mod-smarturl/getting-started/installation/) `1.0.2-m405` o posterior, instalado antes que la extensión.

## Instalar desde una versión publicada

1. Descargue el último ZIP `-m405` de las [versiones publicadas de la extensión](https://github.com/didactika/moodle-smarturlsource_courseurls/releases).
2. Vaya a **Administración del sitio > Extensiones > Instalar extensiones** y pulse **Seleccione un archivo...** (1) para elegir el ZIP.
3. Pulse **Instalar extensión desde el archivo ZIP** (2) y siga las indicaciones.

![El instalador de extensiones con el botón de seleccionar un archivo (1) y el botón de instalar desde el archivo ZIP (2)](asset:es/install-zip.png)

Moodle coloca la extensión en `mod/smarturl/catalogue/source/courseurls`, o en `public/mod/smarturl/catalogue/source/courseurls` a partir de Moodle 5.1. El servidor web debe poder escribir en la carpeta de los catálogos.

## Instalar desde Git

Ejecute estas órdenes desde la raíz de Moodle:

```bash
# Moodle 4.5 and 5.0
git clone -b MOODLE_405_STABLE https://github.com/didactika/moodle-smarturlsource_courseurls.git mod/smarturl/catalogue/source/courseurls
# Moodle 5.1 and 5.2
git clone -b MOODLE_405_STABLE https://github.com/didactika/moodle-smarturlsource_courseurls.git public/mod/smarturl/catalogue/source/courseurls
php admin/cli/upgrade.php
```

Resultado esperado: la extensión aparece activada en **Administración del sitio > Extensiones > Módulos de Actividad > Smart URL > Extensiones**. Vea [Elegir una actividad URL](page:guides/choose-a-url-activity).

El ZIP publicado lleva solo los textos en inglés. Una copia de Git tiene además los de español, francés, italiano y portugués.

## Actualizar

1. Sustituya los archivos de la extensión por los de la nueva versión, subiendo su ZIP como arriba o con `git pull` en la carpeta de la extensión.
2. Termine la actualización en **Administración del sitio** o con `php admin/cli/upgrade.php`.

## Quitar

> [!NOTE]
> La extensión no tiene ajustes ni datos propios. Para retirar el catálogo durante un tiempo, desactive su interruptor en **Administración del sitio > Extensiones > Módulos de Actividad > Smart URL > Extensiones** en lugar de desinstalarla.

1. Vaya a **Administración del sitio > Extensiones > Vista general de extensiones**, busque **Enlaces del curso** y pulse **Desinstalar** (1).
2. Lea el aviso y pulse **Continuar**.
3. Cuando Moodle pregunte si quiere quitar la carpeta de la extensión, pulse **Continuar**. Si el servidor web no puede borrarla, borre usted `mod/smarturl/catalogue/source/courseurls`, o `public/mod/smarturl/catalogue/source/courseurls` a partir de Moodle 5.1. Una carpeta que se quede se vuelve a instalar en la siguiente actualización.

![La fila de Enlaces del curso en la vista general de extensiones, con el enlace Desinstalar (1)](asset:es/uninstall.png)

Las actividades Smart URL creadas con ella se quedan como están: cada una tiene su propia copia del enlace.

## Siguiente paso

[Elegir una actividad URL](page:guides/choose-a-url-activity).
