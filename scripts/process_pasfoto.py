import sys
import os
from PIL import Image, ImageDraw, ImageFont
import numpy as np
from rembg import remove, new_session

def process_pasfoto(input_path, output_path, bks_logo_path, almuttaqin_logo_path):
    if not os.path.exists(input_path):
        raise FileNotFoundError(f"Input file not found: {input_path}")

    # Open image
    img = Image.open(input_path).convert("RGB")
    
    # 1. Background removal using rembg (u2netp: ultra-fast 4.5MB model)
    # If image is very large, downscale slightly for fast inference (max dimension 1200)
    max_dim = 1200
    if max(img.size) > max_dim:
        scale = max_dim / max(img.size)
        new_size = (int(img.width * scale), int(img.height * scale))
        img = img.resize(new_size, Image.Resampling.LANCZOS)

    try:
        session = new_session("u2netp")
        img_transparent = remove(img, session=session)
    except Exception as e:
        print(f"rembg u2netp failed, fallback default: {e}")
        img_transparent = remove(img)

    # 2. Clean alpha channel and find true bounding box of the person (alpha > 50)
    alpha = np.array(img_transparent.split()[-1])
    # Suppress low-confidence noise
    alpha[alpha < 35] = 0
    img_transparent.putalpha(Image.fromarray(alpha))

    rows = np.where(np.any(alpha > 60, axis=1))[0]
    cols = np.where(np.any(alpha > 60, axis=0))[0]

    if len(rows) > 0 and len(cols) > 0:
        bbox = (cols[0], rows[0], cols[-1], rows[-1])
        person = img_transparent.crop(bbox)
    else:
        person = img_transparent

    target_w = 600
    target_h = 800

    # 3. Create Formal Pasfoto Studio Blue Background (#0050d8 to #084298)
    bg = Image.new("RGBA", (target_w, target_h), (11, 94, 215, 255))
    draw_bg = ImageDraw.Draw(bg)
    
    # Draw soft radial vignette
    center_x = target_w // 2
    center_y = int(target_h * 0.38)
    max_r = int(np.sqrt(center_x**2 + center_y**2) * 1.2)
    
    for r in range(max_r, 0, -10):
        factor = r / max_r
        red = int(20 * (1 - factor))
        green = int(115 - 55 * factor)
        blue = int(230 - 62 * factor)
        draw_bg.ellipse([center_x - r, center_y - r, center_x + r, center_y + r], fill=(red, green, blue, 255))

    # Scale person so head starts comfortably below logos (y ~ 130) and fills down to bottom (y = 800)
    p_w, p_h = person.size
    target_person_h = target_h - 130 # 670px
    scale = target_person_h / p_h
    new_w = int(p_w * scale)
    new_h = int(p_h * scale)
    person_scaled = person.resize((new_w, new_h), Image.Resampling.LANCZOS)
    
    # Position: horizontally centered, head top at y = 130
    pos_x = (target_w - new_w) // 2
    pos_y = 130

    # 4. Composite person onto the blue background
    bg.paste(person_scaled, (pos_x, pos_y), person_scaled)

    # 5. Overlay BKS TPQ Logo (Top-Left)
    if bks_logo_path and os.path.exists(bks_logo_path):
        try:
            bks_logo = Image.open(bks_logo_path).convert("RGBA")
            logo_h = 82
            logo_w = int(bks_logo.width * (logo_h / bks_logo.height))
            bks_logo = bks_logo.resize((logo_w, logo_h), Image.Resampling.LANCZOS)
            
            # Subtle drop shadow or border for clarity
            bg.paste(bks_logo, (24, 24), bks_logo)
        except Exception as e:
            print(f"BKS Logo Error: {e}")

    # 6. Overlay Mushalla Al-Muttaqin Logo (Top-Right)
    if almuttaqin_logo_path and os.path.exists(almuttaqin_logo_path):
        try:
            al_logo = Image.open(almuttaqin_logo_path).convert("RGBA")
            logo_h = 82
            logo_w = int(al_logo.width * (logo_h / al_logo.height))
            al_logo = al_logo.resize((logo_w, logo_h), Image.Resampling.LANCZOS)
            
            pos_x = target_w - logo_w - 24
            bg.paste(al_logo, (pos_x, 24), al_logo)
        except Exception as e:
            print(f"Al-Muttaqin Logo Error: {e}")

    # 7. Bottom Elegant Ribbon / Badge: "TPQ MUSHALLA AL-MUTTAQIN"
    draw = ImageDraw.Draw(bg)
    ribbon_h = 32
    ribbon_y = target_h - ribbon_h
    # Semi-transparent dark emerald / navy ribbon
    draw.rectangle([0, ribbon_y, target_w, target_h], fill=(6, 78, 59, 230))
    # Golden top border on ribbon
    draw.line([0, ribbon_y, target_w, ribbon_y], fill=(245, 158, 11, 255), width=2)
    
    # Ribbon text
    text = "TPQ MUSHALLA AL-MUTTAQIN"
    # Fallback default font
    try:
        font = ImageFont.truetype("arial.ttf", 15)
    except:
        font = ImageFont.load_default()
        
    bbox = draw.textbbox((0, 0), text, font=font)
    text_w = bbox[2] - bbox[0]
    text_h = bbox[3] - bbox[1]
    text_x = (target_w - text_w) // 2
    text_y = ribbon_y + (ribbon_h - text_h) // 2 - 1
    
    draw.text((text_x, text_y), text, fill=(255, 255, 255, 255), font=font)

    # 8. Save final JPEG
    output_dir = os.path.dirname(output_path)
    if output_dir and not os.path.exists(output_dir):
        os.makedirs(output_dir, exist_ok=True)
        
    final_img = bg.convert("RGB")
    final_img.save(output_path, "JPEG", quality=95, optimize=True)
    print(f"SUCCESS: {output_path}")

if __name__ == '__main__':
    if len(sys.argv) >= 5:
        in_path = sys.argv[1]
        out_path = sys.argv[2]
        bks = sys.argv[3]
        almuttaqin = sys.argv[4]
        process_pasfoto(in_path, out_path, bks, almuttaqin)
    else:
        # Default test
        in_path = 'storage/app/public/students/DKthp0YUBzEWBjBaEawtxPswM61L7oXcq0bYM6Zi.jpg'
        out_path = 'storage/app/public/students/test_rembg_blue.jpg'
        bks = 'public/assets/images/logobkstpq.png'
        almuttaqin = 'public/assets/images/logo_almuttaqin.png'
        process_pasfoto(in_path, out_path, bks, almuttaqin)
