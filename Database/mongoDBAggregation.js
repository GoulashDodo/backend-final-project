db.tasks.aggregate([
    {
      $lookup: {
        from: "statuses",
        localField: "status_id",
        foreignField: "status_id",
        as: "status"
      }
    },
    {
      $unwind: {
        path: "$status"
      }
    },
    {
      $lookup: {
        from: "difficulties",
        localField: "difficulty_id",
        foreignField: "difficulty_id",
        as: "difficulty"
      }
    },
    {
      $unwind: {
        path: "$difficulty"
      }
    },
    {
      $lookup: {
        from: "priorities",
        localField: "priority_id",
        foreignField: "priority_id",
        as: "priority"
      }
    },
    {
      $unwind: {
        path: "$priority"
      }
    },
    {
      $project: {
        _id: 0,
        task_id: 1,
        task_begin_date: 1,
        task_finish_date: 1,
        task_title: 1,
        task_desc: 1,
        status: {
          status_id: "$status.status_id",
          status_name: "$status.status_name"
        },
        difficulty: {
          difficulty_id: "$difficulty.difficulty_id",
          difficulty_name: "$difficulty.difficulty_name"
        },
        priority: {
          priority_id: "$priority.priority_id",
          priority_name: "$priority.priority_name"
        }
      }
    }
  ]);