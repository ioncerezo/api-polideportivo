package birt.daw.profesoresAPI.servicio;

import java.util.List;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.stereotype.Service;
import birt.daw.profesoresAPI.entity.Profesor;
import birt.daw.profesoresAPI.dao.ProfesorDAO;

@Service
public class ServicioProfesorImpl implements ServicioProfesor {
	
    @Autowired
    private ProfesorDAO profesorDAO;
	
    @Override
    public List<Profesor> findAll() {
        List<Profesor> listProfesores = profesorDAO.findAll();
        return listProfesores;
    }

    @Override
    public Profesor findById(int id) {
        Profesor prof = profesorDAO.findById(id);
        return prof;
    }

    @Override
    public void save(Profesor prof) {
        profesorDAO.save(prof);
    }

    @Override
    public void deleteById(int id) {
        profesorDAO.deleteById(id);
    }
}