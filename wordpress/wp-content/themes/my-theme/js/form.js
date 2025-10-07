document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('contactForm');
    const submitBtn = document.querySelector('.submit-btn');
    const submitText = document.getElementById('submit-text');

    if (typeof Inputmask !== 'undefined') {
        Inputmask({ mask: '+38 (999) 999-99-99', placeholder: '+38 (___) ___-__-__' }).mask('#phone');
    }
    
    if (typeof $ !== 'undefined' && $.fn.select2) {
        $('.select2-custom').select2({ placeholder: 'Оберіть категорію', allowClear: true, width: '100%' });
    }

    const showError = (fieldId, message) => {
        const field = document.getElementById(fieldId);
        const errorDiv = document.getElementById(fieldId + '-error');
        field.classList.add('error');
        errorDiv.textContent = message;
        errorDiv.style.display = 'block';
    };

    const clearError = (fieldId) => {
        const field = document.getElementById(fieldId);
        const errorDiv = document.getElementById(fieldId + '-error');
        field.classList.remove('error');
        errorDiv.textContent = '';
        errorDiv.style.display = 'none';
    };

    const clearAllErrors = () => ['fullName', 'phone', 'age', 'agreement'].forEach(clearError);

    // Validation 
    const validators = {
        fullName: (value) => value ? true : 'Це поле обов\'язкове',
        phone: (value) => {
            if (!value) return 'Це поле обов\'язкове';
            const phone = value.replace(/\D/g, '');
            return (phone.length === 12 && phone.startsWith('38')) ? true : 'Введіть коректний номер телефону';
        },
        age: (value) => value ? (value >= 1 && value <= 120 ? true : 'Вік повинен бути від 1 до 120 років') : true,
        agreement: (checked) => checked ? true : 'Це поле обов\'язкове'
    };

    const validateField = (fieldId) => {
        clearError(fieldId);
        const field = document.getElementById(fieldId);
        const value = field.type === 'checkbox' ? field.checked : field.value.trim();
        const result = validators[fieldId](value);
        
        if (result !== true) {
            showError(fieldId, result);
            return false;
        }
        return true;
    };

    const validateForm = () => {
        clearAllErrors();
        const required = ['fullName', 'phone', 'agreement'];
        const age = document.getElementById('age').value.trim();
        const requiredValid = required.map(fieldId => validateField(fieldId)).every(result => result);
        const ageValid = !age || validateField('age');
        
        return requiredValid && ageValid;
    };

    // submission
    form.addEventListener('submit', (e) => {
        e.preventDefault();
        if (!validateForm()) return;

        submitBtn.disabled = true;
        submitText.textContent = 'Відправляється...';

        setTimeout(() => {
            alert('Форма успішно відправлена!');
            form.reset();
            clearAllErrors();
            submitBtn.disabled = false;
            submitText.textContent = 'Відправити';
        }, 2000);
    });

    ['fullName', 'phone', 'age'].forEach(id => 
        document.getElementById(id).addEventListener('blur', () => validateField(id))
    );
    document.getElementById('agreement').addEventListener('change', () => validateField('agreement'));

    // Safari fix
    const ageInput = document.getElementById('age');
    ageInput.addEventListener('input', function(e) {
        e.target.value = e.target.value.replace(/[^0-9]/g, '');
    });
});