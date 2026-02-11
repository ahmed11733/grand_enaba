<span class="switch switch-outline switch-icon switch-warning" >
    <label>
        <input type="checkbox"
            onchange="return window.location.href = '{{ route('admin.agents.approve', $agent->id) }}'"
            name="select" />
        <span></span>
    </label>
</span>
