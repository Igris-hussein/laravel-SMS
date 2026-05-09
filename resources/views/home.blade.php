@extends('layouts.app')

@section('title', 'Student Management System | Home')

@section('content')
    <main class="container">
        <section class="hero">
            <h1>Empower Your Educational Institution</h1>
            <p>A modern, fast, and secure student management system designed to make administration effortless. Manage records, view profiles, and streamline operations.</p>
            <div style="display: flex; gap: 1rem; justify-content: center; margin-top: 2rem;">
                <a href="{{ route('register') }}" class="btn btn-primary" style="padding: 1rem 2rem; font-size: 1.1rem;">Get Started Now</a>
                <a href="{{ route('login') }}" class="btn btn-outline" style="padding: 1rem 2rem; font-size: 1.1rem;">Admin Access</a>
            </div>
        </section>

        <section style="display: flex; justify-content: space-around; flex-wrap: wrap; margin-top: 4rem; gap: 2rem;">
            <div style="background: var(--surface); padding: 2rem; border-radius: 1rem; box-shadow: var(--shadow-sm); flex: 1; min-width: 250px; text-align: center;">
                <h3 style="color: var(--primary);">Secure Records</h3>
                <p>Keep student data safe with our robust authentication system.</p>
            </div>
            <div style="background: var(--surface); padding: 2rem; border-radius: 1rem; box-shadow: var(--shadow-sm); flex: 1; min-width: 250px; text-align: center;">
                <h3 style="color: var(--primary);">Easy Management</h3>
                <p>Add, edit, and delete student records with an intuitive dashboard.</p>
            </div>
            <div style="background: var(--surface); padding: 2rem; border-radius: 1rem; box-shadow: var(--shadow-sm); flex: 1; min-width: 250px; text-align: center;">
                <h3 style="color: var(--primary);">Role Based</h3>
                <p>Distinct access levels for administrators and students.</p>
            </div>
        </section>
    </main>
@endsection
