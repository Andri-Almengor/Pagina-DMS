#!/usr/bin/env python3
"""Validación local: archivos críticos del plugin y dependencias del HTML."""
from pathlib import Path
from html.parser import HTMLParser
import sys
R=Path(__file__).resolve().parents[1]
critical=[
'dms-redesign-demo/dms-redesign-demo.php',
'dms-redesign-demo/templates/dms-redesign-demo.php',
'dms-redesign-demo/templates/dms-news-demo.php',
'dms-redesign-demo/templates/dms-single-demo.php',
'dms-redesign-demo/templates/dms-contact-demo.php',
'dms-redesign-demo/templates/dms-login-demo.php',
'dms-redesign-demo/assets/images/header-home.webp',
'dms-redesign-demo/assets/images/clientes-mobile.webp',
'dms-redesign-demo/assets/images/clientes-tablet.webp',
'dms-redesign-demo/assets/js/skeleton.js',
'dms-redesign-demo/assets/css/skeleton.css',
'vista-local/index.html',
'vista-local/assets/images/header-home.webp',
'vista-local/assets/images/clientes-mobile.webp',
'vista-local/assets/images/clientes-tablet.webp',
'vista-local/assets/js/main.js',
'vista-local/assets/css/local-utilities.css',
]
errors=[]
for name in critical:
 p=R/name
 if not p.is_file() or p.stat().st_size==0:errors.append('Falta: '+name)
html=(R/'vista-local/index.html').read_text(encoding='utf-8')
for name in ['header-home.webp','clientes-mobile.webp','clientes-tablet.webp','dms-skeleton','data-hero-dot="1"']:
 if name not in html:errors.append('Referencia ausente en HTML: '+name)
if 'gemini_generated_video' in html or 'dms-cinema' in html:errors.append('Introducción de video antigua sigue activa')
if 'images/hero-intro-mobile.webp' in html or 'images/hero-intro-desktop.webp' in html:
 errors.append('El slide 1 no usa la imagen nueva en todos los tamaños')
print('Archivos comprobados:',len(critical))
if errors:
 print('ERROR:',*errors,sep='\n- ');sys.exit(1)
print('OK: proyecto local completo y referencias básicas correctas')
