package birt.daw.profesoresAPI.controller;

import java.util.List;

import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.web.bind.annotation.DeleteMapping;
import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.PathVariable;
import org.springframework.web.bind.annotation.PostMapping;
import org.springframework.web.bind.annotation.PutMapping;
import org.springframework.web.bind.annotation.RequestBody;
import org.springframework.web.bind.annotation.RequestMapping;
import org.springframework.web.bind.annotation.RestController;

import birt.daw.profesoresAPI.entity.Profesor;
import birt.daw.profesoresAPI.excepciones.*;
import birt.daw.profesoresAPI.servicio.ServicioProfesor;
import jakarta.validation.Valid;

@RestController
@RequestMapping("/api")
public class ProfesoresController {

	@Autowired
	private ServicioProfesor profServicio;
	
	@GetMapping("/profesores")
	public List<Profesor> findAll(){
		return profServicio.findAll();
	}
	
	@GetMapping("/profesores/{idProfesor}")
    public Profesor getUser(@PathVariable int idProfesor){
        Profesor prof = profServicio.findById(idProfesor);
		
        if(prof == null) {
            throw new NoEncotradoExcepcion("No existe el profesor: "+idProfesor);
        }
        
        return prof;
    }
	
	@PostMapping("/profesores")
    public Profesor addUser(@Valid @RequestBody Profesor prof) {
    	prof.setId(0);
    	profServicio.save(prof);
		
        return prof;
		
    }
	
	@PutMapping("/updateprofesores")
    public Profesor updateUser(@Valid @RequestBody Profesor prof) {   	
    	profServicio.save(prof);
		 
        return prof;
    }
	
    @DeleteMapping("/profesores/{id}")
    public String deteteUser(@PathVariable int id) {
        Profesor prof = profServicio.findById(id);
        if(prof == null) {
            throw new NoEncotradoExcepcion("No existe el profesor -"+id);
        }
		
        profServicio.deleteById(id);
		
        return "Eliminado el usuario: "+id;
    }
}