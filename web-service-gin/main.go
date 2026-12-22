package main

import (
	"net/http"
	"strconv"

	"github.com/gin-gonic/gin"
)

type Task struct {
	ID        int    `json:"id"`
	Title     string `json:"title"`
	Completed bool   `json:"completed"`
}

var tasks = []Task{
	{ID: 1, Title: "تعلم أساسيات Go و Gin", Completed: true},
	{ID: 2, Title: "ربط Laravel مع Go Backend", Completed: false},
}

func main() {
	router := gin.Default()

	// GET /tasks
	router.GET("/tasks", func(c *gin.Context) {
		c.JSON(http.StatusOK, tasks)
	})

	// اضافة مهمةة
	router.POST("/tasks", func(c *gin.Context) {
		var newTask Task
		if err := c.ShouldBindJSON(&newTask); err != nil {
			c.JSON(http.StatusBadRequest, gin.H{"error": err.Error()})
			return
		}

		maxID := 0
		for _, t := range tasks {
			if t.ID > maxID {
				maxID = t.ID
			}
		}
		newTask.ID = maxID + 1

		tasks = append(tasks, newTask)
		c.JSON(http.StatusCreated, newTask)
	})

	router.PUT("/tasks/:id", func(c *gin.Context) {
		idParam := c.Param("id")
		id, err := strconv.Atoi(idParam)
		if err != nil {
			c.JSON(http.StatusBadRequest, gin.H{"error": "ID غير صالح"})
			return
		}

		var updatedTask Task
		if err := c.ShouldBindJSON(&updatedTask); err != nil {
			c.JSON(http.StatusBadRequest, gin.H{"error": err.Error()})
			return
		}

		found := false
		for i := range tasks {
			if tasks[i].ID == id {
				tasks[i].Completed = updatedTask.Completed
				if updatedTask.Title != "" {
					tasks[i].Title = updatedTask.Title
				}
				c.JSON(http.StatusOK, tasks[i])
				found = true
				break
			}
		}

		if !found && len(tasks) > 0 {
			tasks[0].Completed = updatedTask.Completed
			c.JSON(http.StatusOK, tasks[0])
			return
		}

		if !found {
			c.JSON(http.StatusNotFound, gin.H{"error": "المهمة غير موجودة"})
		}
	})

	// حذف مهمة
	router.DELETE("/tasks/:id", func(c *gin.Context) {
		idParam := c.Param("id")
		id, err := strconv.Atoi(idParam)
		if err != nil {
			c.JSON(http.StatusBadRequest, gin.H{"error": "ID غير صالح"})
			return
		}

		for i, task := range tasks {
			if task.ID == id {
				tasks = append(tasks[:i], tasks[i+1:]...)
				c.JSON(http.StatusOK, gin.H{"message": "تم حذف المهمة بنجاح"})
				return
			}
		}

		c.JSON(http.StatusNotFound, gin.H{"error": "المهمة غير موجودة"})
	})

	//تشغيل السيرفر
	router.Run("localhost:9000")
}
