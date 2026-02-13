<?php

namespace App\Livewire\Estudiantes;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Estudiante;
use Livewire\Attributes\Url;
use Maatwebsite\Excel\Facades\Excel;

class EstudiantesIndex extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public $search = '';

    public $perPage = 10;

    public $showDeleteModal = false;
    public $estudianteIdBeingDeleted = null;
    public $estudianteNameBeingDeleted = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function confirmEstudianteDeletion($id, $name)
    {
        $this->estudianteIdBeingDeleted = $id;
        $this->estudianteNameBeingDeleted = $name;
        $this->showDeleteModal = true;
    }

    public function delete()
    {
        $estudiante = Estudiante::findOrFail($this->estudianteIdBeingDeleted);
        $estudiante->delete();

        $this->showDeleteModal = false;
        session()->flash('success', 'Estudiante eliminado exitosamente.');
    }

    public function export()
    {
        abort_if(!auth()->user()->can('estudiantes.export'), 403);
        return Excel::download(new \App\Exports\EstudiantesExport, 'estudiantes_' . now()->format('Y_m_d_His') . '.xlsx');
    }

    public function render()
    {
        $estudiantes = Estudiante::with('persona')
            ->whereHas('persona', function($query) {
                $query->where('nombre', 'like', '%' . $this->search . '%')
                    ->orWhere('apellido', 'like', '%' . $this->search . '%')
                    ->orWhere('dni', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%');
            })
            ->latest()
            ->paginate($this->perPage);


        return view('livewire.estudiantes.estudiantes-index', [
            'estudiantes' => $estudiantes
        ]);
    }
}
