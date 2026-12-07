export function slugify(text) {
    if (!text) return '';

    return text
        .toString()
        .normalize('NFD')                   // Separa tildes y diacríticos
        .replace(/[\u0300-\u036f]/g, '')    // Elimina tildes/diacríticos
        .toLowerCase()
        .trim()
        .replace(/[^a-z0-9\s-]/g, '')       // Quita caracteres especiales
        .replace(/[\s_-]+/g, '-')           // Reemplaza espacios/guiones bajos por un solo '-'
        .replace(/^-+|-+$/g, '');           // Quita guiones al inicio o final
}

// Normalizar texto para ignorar mayúsculas y tildes
export function normalizarTexto(texto) {
    if (!texto) return '';
    
    return texto
        .toLowerCase()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '');
};
// resources/js/Utils/helpers.js

/**
 * Formatea un datetime ("YYYY-MM-DD HH:mm:ss") en:
 * - fecha: "MM--DD--YYYY"
 * - hora:  "HH:mm"
 */
// resources/js/Utils/helpers.js

/**
 * Formatea un datetime ("YYYY-MM-DD HH:mm:ss" o ISO) en:
 * - fecha: "YYYY-MM-DD" (compatible con <input type="date">)
 * - hora:  "HH:mm"
 */
export function formatDateTimeSplit(dateTimeStr) {
    if (!dateTimeStr) {
        return { fecha: '', hora: '' };
    }

    const cleaned = dateTimeStr.toString().trim().replace('T', ' ');
    const [datePart, timePart = ''] = cleaned.split(/\s+/);

    // Extrae o construye YYYY-MM-DD
    let fechaFormateada = '';
    if (/^\d{4}-\d{2}-\d{2}$/.test(datePart)) {
        fechaFormateada = datePart;
    } else {
        const parsed = new Date(cleaned);
        if (!Number.isNaN(parsed.getTime())) {
            const yyyy = parsed.getFullYear();
            const mm = String(parsed.getMonth() + 1).padStart(2, '0');
            const dd = String(parsed.getDate()).padStart(2, '0');
            fechaFormateada = `${yyyy}-${mm}-${dd}`;
        }
    }

    // Extrae HH:mm
    const timeMatch = timePart.match(/^(\d{2}:\d{2})/);
    let horaFormateada = timeMatch ? timeMatch[1] : '';

    if (!horaFormateada) {
        const parsed = new Date(cleaned);
        if (!Number.isNaN(parsed.getTime())) {
            const hh = String(parsed.getHours()).padStart(2, '0');
            const min = String(parsed.getMinutes()).padStart(2, '0');
            horaFormateada = `${hh}:${min}`;
        }
    }

    return {
        fecha: fechaFormateada,
        hora: horaFormateada,
    };
}

/**
 * Formatea una fecha YYYY-MM-DD o ISO a formato local (ej: dd/mm/aaaa).
 */
export function formatDate(dateString, locale = 'es-PY') {
    if (!dateString) return '';

    const fecha = new Date(`${dateString.toString().slice(0, 10)}T00:00:00`);
    if (Number.isNaN(fecha.getTime())) return dateString;

    return fecha.toLocaleDateString(locale, {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
    });
}