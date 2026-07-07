package birt.daw.profesoresAPI.dao;

import java.util.List;
import birt.daw.profesoresAPI.entity.Profesor;

public interface ProfesorDAO {
    
    public List<Profesor> findAll();
    
    public Profesor findById(int id);
    
    public void save(Profesor alumn);
    
    public void deleteById(int id);
}
