<?php
declare(strict_types=1);

namespace App\Controller;
use Cake\I18n\FrozenTime;
/**
 * Libros Controller
 *
 * @property \App\Model\Table\LibrosTable $Libros
 */
class LibrosController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Libros->find();
        $libros = $this->paginate($query);

        $this->set(compact('libros'));
    }

    /**
     * View method
     *
     * @param string|null $id Libro id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $libro = $this->Libros->get($id, contain: []);
        $this->set(compact('libro'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $libro = $this->Libros->newEmptyEntity();
        if ($this->request->is('post')) {
            $libro = $this->Libros->patchEntity($libro, $this->request->getData());

                //Agregar imagen del libro
                $img = $this->request->getData('imagen');
                
                if($img)
                {
                    $time = FrozenTime::now()->toUnixString();
                    $nombreImagen = $time ."_". $img->getClientFileName();
                    $ruta = WWW_ROOT."img/libros/".$nombreImagen;
                    $img->moveTo($ruta);
                    $libro->imagen = $nombreImagen;
                }

            if ($this->Libros->save($libro)) {
                $this->Flash->success(__('¡El libro se a guardado correctamente!.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('El libro no se guardo. Por favor, intenta de nuevo.'));
        }
        $this->set(compact('libro'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Libro id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $libro = $this->Libros->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            
            $imagenAnterior = $libro->imagen;
            $libro = $this->Libros->patchEntity($libro, $this->request->getData());
            $imagen = $this->request->getData('imagen');
            $libro->imagen = $imagenAnterior;

            if($imagen->getClientFilename()) {
                //borrar imagen
                if(file_exists(WWW_ROOT."img/libros/".$imagenAnterior)):
                    unlink(WWW_ROOT."img/libros/".$imagenAnterior);
                endif;

                    $time = FrozenTime::now()->toUnixString();
                    $nombreImagen = $time ."_". $imagen->getClientFileName();
                    $ruta = WWW_ROOT."img/libros/".$nombreImagen;
                    $imagen->moveTo($ruta);
                    $libro->imagen = $nombreImagen;
            }
            
            if ($this->Libros->save($libro)) {
                $this->Flash->success(__('The libro has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The libro could not be saved. Please, try again.'));
        }
        $this->set(compact('libro'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Libro id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $libro = $this->Libros->get($id);
        $img = WWW_ROOT."img/libros/".$libro['imagen'];

        //borrar imagen
        if(file_exists($img)):
            unlink($img);
        endif;

        if ($this->Libros->delete($libro)) {
            $this->Flash->success(__('El libro se ha borrado.'));
        } else {
            $this->Flash->error(__('No se pudo eliminar. Por favor, intenta de nuevo.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
