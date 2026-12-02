// ============== VALIDATION HELPERS ==============
const Val = {
    show(field, msg) {
        field.classList.add('error');
        const err = field.parentElement.querySelector('.error-msg');
        if (err) { err.textContent = msg; err.classList.add('show'); }
        return false;
    },
    clear(field) {
        field.classList.remove('error');
        const err = field.parentElement.querySelector('.error-msg');
        if (err) { err.textContent = ''; err.classList.remove('show'); }
    },
    clearAll(form) {
        form.querySelectorAll('.form-control').forEach(f => Val.clear(f));
    },
    required(field, label) {
        if (!field.value.trim()) return Val.show(field, `${label} is required`);
        Val.clear(field); return true;
    },
    email(field) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!field.value.trim()) return Val.show(field, 'Email is required');
        if (!re.test(field.value)) return Val.show(field, 'Enter a valid email address');
        Val.clear(field); return true;
    },
    phone(field) {
        const re = /^[6-9]\d{9}$/;
        if (!field.value.trim()) return Val.show(field, 'Phone number is required');
        if (!re.test(field.value)) return Val.show(field, 'Enter valid 10-digit mobile number');
        Val.clear(field); return true;
    },
    aadhaar(field) {
        const re = /^\d{12}$/;
        if (field.value && !re.test(field.value)) return Val.show(field, 'Aadhaar must be 12 digits');
        Val.clear(field); return true;
    },
    password(field) {
        const v = field.value;
        if (!v) return Val.show(field, 'Password is required');
        if (v.length < 6) return Val.show(field, 'Password must be at least 6 characters');
        if (!/[A-Z]/.test(v)) return Val.show(field, 'Must include at least one uppercase letter');
        if (!/[0-9]/.test(v)) return Val.show(field, 'Must include at least one number');
        Val.clear(field); return true;
    },
    confirmPassword(field, original) {
        if (!field.value) return Val.show(field, 'Please confirm your password');
        if (field.value !== original.value) return Val.show(field, 'Passwords do not match');
        Val.clear(field); return true;
    },
    select(field, label) {
        if (!field.value) return Val.show(field, `Please select ${label}`);
        Val.clear(field); return true;
    },
    minLen(field, label, min) {
        if (!field.value.trim()) return Val.show(field, `${label} is required`);
        if (field.value.trim().length < min) return Val.show(field, `${label} must be at least ${min} characters`);
        Val.clear(field); return true;
    }
};

// ============== REGISTER FORM ==============
function validateRegister(form) {
    let ok = true;
    ok = Val.required(form.querySelector('[name=name]'), 'Full name') && ok;
    ok = Val.email(form.querySelector('[name=email]')) && ok;
    ok = Val.phone(form.querySelector('[name=phone]')) && ok;
    if (form.querySelector('[name=aadhaar]')?.value) {
        ok = Val.aadhaar(form.querySelector('[name=aadhaar]')) && ok;
    }
    ok = Val.select(form.querySelector('[name=gender]'), 'gender') && ok;
    ok = Val.required(form.querySelector('[name=dob]'), 'Date of birth') && ok;
    ok = Val.select(form.querySelector('[name=state]'), 'state') && ok;
    ok = Val.select(form.querySelector('[name=category]'), 'category') && ok;
    ok = Val.password(form.querySelector('[name=password]')) && ok;
    ok = Val.confirmPassword(form.querySelector('[name=confirm_password]'), form.querySelector('[name=password]')) && ok;
    return ok;
}

// ============== LOGIN FORM ==============
function validateLogin(form) {
    let ok = true;
    ok = Val.email(form.querySelector('[name=email]')) && ok;
    ok = Val.required(form.querySelector('[name=password]'), 'Password') && ok;
    return ok;
}

// ============== CONTACT FORM ==============
function validateContact(form) {
    let ok = true;
    ok = Val.required(form.querySelector('[name=name]'), 'Name') && ok;
    ok = Val.email(form.querySelector('[name=email]')) && ok;
    ok = Val.required(form.querySelector('[name=subject]'), 'Subject') && ok;
    ok = Val.minLen(form.querySelector('[name=message]'), 'Message', 20) && ok;
    return ok;
}

// ============== SCHEME FORM (ADMIN) ==============
function validateScheme(form) {
    let ok = true;
    ok = Val.required(form.querySelector('[name=title]'), 'Scheme title') && ok;
    ok = Val.minLen(form.querySelector('[name=description]'), 'Description', 30) && ok;
    ok = Val.required(form.querySelector('[name=ministry]'), 'Ministry') && ok;
    ok = Val.select(form.querySelector('[name=category]'), 'category') && ok;
    ok = Val.minLen(form.querySelector('[name=eligibility]'), 'Eligibility', 10) && ok;
    ok = Val.minLen(form.querySelector('[name=benefits]'), 'Benefits', 10) && ok;
    ok = Val.required(form.querySelector('[name=deadline]'), 'Deadline') && ok;
    return ok;
}

// ============== PROFILE FORM ==============
function validateProfile(form) {
    let ok = true;
    ok = Val.required(form.querySelector('[name=name]'), 'Full name') && ok;
    ok = Val.phone(form.querySelector('[name=phone]')) && ok;
    if (form.querySelector('[name=aadhaar]')?.value) {
        ok = Val.aadhaar(form.querySelector('[name=aadhaar]')) && ok;
    }
    return ok;
}

// ============== PASSWORD CHANGE FORM ==============
function validatePasswordChange(form) {
    let ok = true;
    ok = Val.required(form.querySelector('[name=current_password]'), 'Current password') && ok;
    ok = Val.password(form.querySelector('[name=new_password]')) && ok;
    ok = Val.confirmPassword(form.querySelector('[name=confirm_new_password]'), form.querySelector('[name=new_password]')) && ok;
    return ok;
}

// ============== REAL-TIME VALIDATION ==============
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.form-control').forEach(field => {
        field.addEventListener('blur', () => {
            const name = field.name;
            if (name === 'email') Val.email(field);
            else if (name === 'phone') Val.phone(field);
            else if (name === 'aadhaar' && field.value) Val.aadhaar(field);
            else if (name === 'password') Val.password(field);
            else if (field.value) Val.clear(field);
        });
    });

    // Password strength indicator
    const pwdField = document.querySelector('[name=password]');
    if (pwdField) {
        const indicator = document.getElementById('pwd-strength');
        if (indicator) {
            pwdField.addEventListener('input', () => {
                const v = pwdField.value;
                let score = 0;
                if (v.length >= 6) score++;
                if (v.length >= 10) score++;
                if (/[A-Z]/.test(v)) score++;
                if (/[0-9]/.test(v)) score++;
                if (/[^A-Za-z0-9]/.test(v)) score++;
                const levels = ['','Weak','Fair','Good','Strong','Very Strong'];
                const colors = ['','#ef4444','#f59e0b','#3b82f6','#10b981','#059669'];
                indicator.textContent = levels[score] || '';
                indicator.style.color = colors[score] || '';
            });
        }
    }

    // Auto-dismiss alerts
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(a => {
            a.style.transition = 'opacity 0.5s';
            a.style.opacity = '0';
            setTimeout(() => a.remove(), 500);
        });
    }, 4000);

    // Confirm delete
    document.querySelectorAll('[data-confirm]').forEach(btn => {
        btn.addEventListener('click', e => {
            if (!confirm(btn.dataset.confirm || 'Are you sure?')) e.preventDefault();
        });
    });
});

// ============== MODAL HELPERS ==============
function openModal(id) { document.getElementById(id).classList.add('active'); }
function closeModal(id) { document.getElementById(id).classList.remove('active'); }

// Search filter
function liveSearch(inputId, tableId) {
    const input = document.getElementById(inputId);
    const table = document.getElementById(tableId);
    if (!input || !table) return;
    input.addEventListener('input', () => {
        const q = input.value.toLowerCase();
        table.querySelectorAll('tbody tr').forEach(tr => {
            tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
    });
}
