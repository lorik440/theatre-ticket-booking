const form = document.querySelector('.publish');
const fields = form.elements;
const display = (id, text) => document.getElementById(id).textContent = text;
let photoUrl;

fields.poster.addEventListener('change', () => {
    const file = fields.poster.files[0];
    if (photoUrl) URL.revokeObjectURL(photoUrl);
    const valid = file && ['image/jpeg','image/png'].includes(file.type) && file.size <= 2097152;
    fields.poster.setCustomValidity(file && !valid ? (document.documentElement.lang==='en'?'Choose a JPG or PNG up to 2 MB.':'Zgjidh një JPG ose PNG deri në 2 MB.') : '');
    photoUrl = valid ? URL.createObjectURL(file) : '';
    document.getElementById('preview').src = photoUrl || '../assets/art/mask.svg';
});

function previewShow() {
    display('previewName', fields.namedItem('name').value || (document.documentElement.lang==='en'?'Show title':'Titulli i shfaqjes'));
    display('previewGenre', [fields.genre.value || (document.documentElement.lang==='en'?'Genre':'Zhanri'), fields.minutes.value && fields.minutes.value + ' min', Number(fields.age.value) ? fields.age.value + '+' : (document.documentElement.lang==='en'?'All ages':'Të gjitha moshat')].filter(Boolean).join(' · '));
    const date = fields.date.value && new Date(fields.date.value).toLocaleString(document.documentElement.lang==='en'?'en-GB':'sq-AL', {dateStyle:'medium',timeStyle:'short'});
    const end = date && fields.minutes.value && new Date(new Date(fields.date.value).getTime() + Number(fields.minutes.value) * 60000);
    const interval = end ? date + '–' + end.toLocaleTimeString(document.documentElement.lang==='en'?'en-GB':'sq-AL', {hour:'2-digit',minute:'2-digit'}) : date;
    display('previewTime', [interval, fields.hall.value].filter(Boolean).join(' · ') || (document.documentElement.lang==='en'?'Date and hall':'Data dhe salla'));
    const cents = Math.round(Number(fields.price.value) * 100);
    const total = Math.round(cents * (100 - Number(fields.discount.value)) / 100);
    display('previewPrice', cents ? (total / 100).toFixed(2) + ' €' : (document.documentElement.lang==='en'?'Ticket price':'Çmimi për biletë'));
}
form.addEventListener('input', previewShow);
previewShow();
