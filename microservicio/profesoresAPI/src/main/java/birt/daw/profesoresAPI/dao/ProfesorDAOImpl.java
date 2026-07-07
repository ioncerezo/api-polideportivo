package birt.daw.profesoresAPI.dao;

import java.util.List;
import jakarta.persistence.EntityManager;
import org.hibernate.query.Query;
import org.hibernate.Session;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.stereotype.Repository;
import org.springframework.transaction.annotation.Transactional;
import birt.daw.profesoresAPI.entity.Profesor;

@Repository
public class ProfesorDAOImpl implements ProfesorDAO {
    
    @Autowired
    private EntityManager entityManager;
    
    @Override
    @Transactional 
    public List<Profesor> findAll() {
        Session currentSession = entityManager.unwrap(Session.class);
        Query<Profesor> theQuery = currentSession.createQuery("from Profesor", Profesor.class);
        List<Profesor> prof = theQuery.getResultList();
        return prof;
    }


	@Override
    @Transactional
    public Profesor findById(int id) {
        Session currentSession = entityManager.unwrap(Session.class);
        Profesor prof = currentSession.get(Profesor.class, id);
        return prof;
    }

    @Override
    @Transactional
    public void save(Profesor prof) {
         Session currentSession = entityManager.unwrap(Session.class);
         //Metodo eliminado en hibernate 6
         //currentSession.saveOrUpdate(prof);
         
         //Sustituto
         currentSession.merge(prof);
    }

    @Override
    @Transactional
    public void deleteById(int id) {
        Session currentSession = entityManager.unwrap(Session.class);
        Query<Profesor> theQuery = currentSession.createQuery("DELETE from Profesor where id= ?1");
        theQuery.setParameter(1, id);
        theQuery.executeUpdate();           
    }
}