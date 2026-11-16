# 📸 GUÍA DE INTEGRACIÓN DE IMÁGENES — FITMANAGER PRO

Esta carpeta (`public/img/`) está configurada en todo el sistema. Si colocas las imágenes con los nombres y formatos indicados a continuación, el sistema las reconocerá y mostrará **inmediatamente** en la interfaz:

---

## 1. Branding & Logotipo (`public/img/branding/`)
| Nombre de Archivo | Formato | Resolución Recomendada | Dónde se muestra |
|---|---|---|---|
| `logo.png` o `logo.svg` | PNG o SVG transparente | 512 x 512 px | Menú lateral (Sidebar), barra superior y pantalla de Login |
| `login_hero.jpg` o `gym_bg.jpg` | JPG o WebP | 1920 x 1080 px | Fondo panorámico de la pantalla de Login con degradado violeta |

---

## 2. Máquinas & Equipamiento (`public/img/maquinas/`)
Puedes nombrar la imagen por el **ID de la máquina** o por **palabra clave**:
| Nombre de Archivo | Máquina en el Sistema | Zona |
|---|---|---|
| `1.jpg` o `prensa.jpg` | Prensa de Piernas 45° | Musculación |
| `2.jpg` o `caminadora.jpg` | Caminadora Proform T7 | Cardio |
| `3.jpg` o `polea.jpg` | Polea Alta Dorsales | Musculación |
| `4.jpg` o `airbike.jpg` o `bici.jpg` | Bicicleta Spinning AirBike | Cardio |
| `5.jpg` o `banco.jpg` | Banco Plano Pecho Olímpico | Pesas Libres |

> *Nota: También acepta formatos `.png`, `.jpeg` y `.webp`.*

---

## 3. Fotos de Perfil / Atletas & Personal (`public/img/usuarios/`)
Para mostrar avatares reales en lugar de las iniciales circulares:
| Nombre de Archivo | Usuario | Rol |
|---|---|---|
| `1.jpg` | Administrador FitManager | ADMIN |
| `2.jpg` | Carlos Recepción | RECEPCION |
| `3.jpg` | Marco Trainer | ENTRENADOR |
| `4.jpg` | Jhoel Atleta | CLIENTE |
| `avatar.jpg` | Avatar por defecto para cualquier usuario sin foto | Todos |

---

## 4. Planes & Tarifas (`public/img/planes/`)
| Nombre de Archivo | Plan |
|---|---|
| `1.jpg` o `vip.jpg` | Plan Mensual VIP |
| `2.jpg` o `pro.jpg` | Plan Trimestral Pro |
| `3.jpg` o `black.jpg` | Plan Anual Black |

---

> ✨ **Nota de Diseño:** Si no colocas una imagen, el sistema cuenta con **degradados dinámicos y placeholders modernos automáticos** para garantizar que la interfaz siempre se vea de calidad premium.
